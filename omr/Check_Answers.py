import cv2
import numpy as np
import sys
import os
import json
import traceback

def detect_bubble_grid(img, filename):
    """
    Improved detection:
    - finds main grid area (rectangular contour)
    - for each column, runs localized contour detection
    - groups centroids into rows and picks 5 boxes per row (left->right)
    - measures mean intensity inside each box to decide filled bubble
    """
    try:
        # rotate if needed
        img = cv2.rotate(img, cv2.ROTATE_90_CLOCKWISE)
        gray = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)

        # Preprocess (helps robust detection)
        blur = cv2.GaussianBlur(gray, (5, 5), 0)
        thresh = cv2.adaptiveThreshold(
            blur, 255, cv2.ADAPTIVE_THRESH_MEAN_C, cv2.THRESH_BINARY_INV, 21, 10
        )

        # Find contours and attempt to detect main rectangular grid
        contours, _ = cv2.findContours(thresh, cv2.RETR_EXTERNAL, cv2.CHAIN_APPROX_SIMPLE)
        contours = sorted(contours, key=cv2.contourArea, reverse=True)

        grid_bbox = None
        for c in contours:
            peri = cv2.arcLength(c, True)
            approx = cv2.approxPolyDP(c, 0.02 * peri, True)
            # prefer large rectangles (4-vertex approximation)
            if len(approx) == 4:
                xg, yg, wg, hg = cv2.boundingRect(approx)
                area = wg * hg
                if area > 0.02 * gray.shape[0] * gray.shape[1]:  # large enough
                    grid_bbox = (xg, yg, wg, hg)
                    break

        # fallback: reasonable default crop if we couldn't find a clean rectangle
        if grid_bbox is None:
            h_full, w_full = gray.shape
            xg = int(w_full * 0.08)
            yg = int(h_full * 0.25)
            wg = int(w_full * 0.82)
            hg = int(h_full * 0.55)
            grid_bbox = (xg, yg, wg, hg)

        xg, yg, wg, hg = grid_bbox
        # roi = the region where bubbles are expected
        roi_gray = gray[yg:yg+hg, xg:xg+wg]
        debug_img = img.copy()

        # Layout parameters (expected)
        cols, rows, choices = 4, 25, 5
        col_width = wg / cols
        row_height = hg / rows

        results = []
        total_bubbles = 0

        # Helper: detect candidate bubble bounding boxes inside subregion
        def detect_bubbles_in_rect(sub_gray, approx_bubble_diameter):
            """
            returns list of (cx, cy, w, h, x1, y1, x2, y2)
            """
            # local adaptive threshold + closing to connect marks
            loc_blur = cv2.GaussianBlur(sub_gray, (5,5), 0)
            loc_thresh = cv2.adaptiveThreshold(
                loc_blur, 255, cv2.ADAPTIVE_THRESH_MEAN_C, cv2.THRESH_BINARY_INV, 15, 6
            )
            # closing to fill holes inside filled bubbles
            kern = cv2.getStructuringElement(cv2.MORPH_ELLIPSE, (3,3))
            loc_closed = cv2.morphologyEx(loc_thresh, cv2.MORPH_CLOSE, kern, iterations=2)

            cnts, _ = cv2.findContours(loc_closed, cv2.RETR_EXTERNAL, cv2.CHAIN_APPROX_SIMPLE)
            candidates = []
            for c in cnts:
                bx, by, bw, bh = cv2.boundingRect(c)
                area = bw * bh
                # Accept boxes roughly the size of expected bubble (tuned ranges)
                min_d = max(4, int(approx_bubble_diameter * 0.5))
                max_d = max(6, int(approx_bubble_diameter * 2.2))
                if min_d <= bw <= max_d and min_d <= bh <= max_d and area > 10:
                    cx = bx + bw // 2
                    cy = by + bh // 2
                    candidates.append((cx, cy, bw, bh, bx, by, bx + bw, by + bh))
            return candidates

        # Process each column separately
        for col in range(cols):
            # absolute coords for column region in full image
            col_x1 = xg + int(col * col_width)
            col_x2 = xg + int((col + 1) * col_width)
            col_w = col_x2 - col_x1

            # crop that column's gray area
            col_gray = gray[yg:yg+hg, col_x1:col_x2]

            # estimate bubble diameter from column width
            approx_bubble_w = max(6, int((col_w / choices) * 0.9))
            candidates = detect_bubbles_in_rect(col_gray, approx_bubble_w)

            # translate candidate coords to image full coordinates
            candidates_full = []
            for (cx, cy, bw, bh, x1, y1, x2, y2) in candidates:
                candidates_full.append((cx + col_x1, cy + yg, bw, bh, x1 + col_x1, y1 + yg, x2 + col_x1, y2 + yg))

            # if not enough candidates found, fallback to simple grid splitting for this column
            if len(candidates_full) < rows * choices * 0.6:
                # fallback: generate boxes via fixed-grid within this column (robust fallback)
                for row in range(rows):
                    y1 = yg + int(row * row_height)
                    y2 = yg + int((row + 1) * row_height)
                    opt_w = col_w / choices
                    for opt in range(choices):
                        ox1 = int(col_x1 + opt * opt_w)
                        ox2 = int(col_x1 + (opt + 1) * opt_w)
                        # measure mean intensity
                        roi_box = gray[y1:y2, ox1:ox2]
                        mean_intensity = np.mean(roi_box) if roi_box.size > 0 else 255
                        total_bubbles += 1
                        # choose as filled if dark enough
                        if mean_intensity < 200:
                            q_num = row + 1 + col * rows
                            opt_letter = chr(65 + opt)
                            results.append({"question": q_num, "answer": opt_letter})
                            # draw debug
                            cv2.rectangle(debug_img, (ox1, y1), (ox2, y2), (0,255,0), 3)
                            cv2.circle(debug_img, ( (ox1+ox2)//2, (y1+y2)//2 ), 6, (0,0,255), 2)
                continue  # proceed to next column

            # group candidates into rows by clustering on y
            # sort by y
            candidates_full.sort(key=lambda c: c[1])

            rows_groups = []
            current_group = [candidates_full[0]]
            for cand in candidates_full[1:]:
                prev_mean_y = np.mean([c[1] for c in current_group])
                if abs(cand[1] - prev_mean_y) <= max(8, row_height * 0.4):
                    current_group.append(cand)
                else:
                    rows_groups.append(current_group)
                    current_group = [cand]
            rows_groups.append(current_group)

            # if we got more or fewer groups than expected, try merging/splitting heuristics
            # aim to have exactly `rows` groups
            if len(rows_groups) != rows:
                # if too many, merge closest groups
                while len(rows_groups) > rows:
                    # find the pair with smallest y-gap
                    gaps = [(i, abs(np.mean([c[1] for c in rows_groups[i+1]]) - np.mean([c[1] for c in rows_groups[i]]))) for i in range(len(rows_groups)-1)]
                    merge_idx = min(gaps, key=lambda x: x[1])[0]
                    rows_groups[merge_idx] = rows_groups[merge_idx] + rows_groups.pop(merge_idx+1)
                # if too few, try split largest groups by x into multiple rows
                while len(rows_groups) < rows:
                    # find group with largest y-span and split by x coordinate into two
                    spans = [max([c[1] for c in g]) - min([c[1] for c in g]) for g in rows_groups]
                    split_idx = int(np.argmax(spans))
                    group = rows_groups.pop(split_idx)
                    group = sorted(group, key=lambda c: c[0])
                    mid = len(group)//2
                    rows_groups.insert(split_idx, group[:mid])
                    rows_groups.insert(split_idx+1, group[mid:])

            # now each row group should contain roughly choices candidates (maybe more)
            for r_idx, group in enumerate(rows_groups[:rows]):  # protect against extras
                # sort by x and pick the best `choices` boxes
                group_sorted = sorted(group, key=lambda c: c[0])
                # attempt to pick `choices` boxes evenly across the width:
                if len(group_sorted) >= choices:
                    # if there are more than choices, try to cluster them by x into `choices` bins
                    xs = np.array([c[0] for c in group_sorted])
                    # simple splitter: divide width into choices bins and pick nearest in each bin
                    min_x, max_x = xs.min(), xs.max()
                    bins = np.linspace(min_x, max_x, choices+1)
                    selected = []
                    for b in range(choices):
                        in_bin = [c for c in group_sorted if bins[b] <= c[0] <= bins[b+1]]
                        if not in_bin:
                            # fallback: pick closest to bin center from remaining
                            candidates_left = [c for c in group_sorted if c not in selected]
                            if not candidates_left:
                                continue
                            center = (bins[b] + bins[b+1]) / 2
                            pick = min(candidates_left, key=lambda c: abs(c[0]-center))
                        else:
                            pick = min(in_bin, key=lambda c: abs(c[0] - (bins[b]+bins[b+1])/2))
                        selected.append(pick)
                else:
                    # too few candidates; pad with synthetic boxes evenly distributed
                    min_x = min([c[0] for c in group_sorted])
                    max_x = max([c[0] for c in group_sorted])
                    selected = group_sorted.copy()
                    while len(selected) < choices:
                        # generate synthetic centers evenly
                        new_x = int(min_x + (len(selected)+0.5) * ( (max_x-min_x) / max(1, choices) ))
                        new_y = int(np.mean([c[1] for c in group_sorted]))
                        selected.append((new_x, new_y, approx_bubble_w, approx_bubble_w, new_x-approx_bubble_w//2, new_y-approx_bubble_w//2, new_x+approx_bubble_w//2, new_y+approx_bubble_w//2))

                # evaluate each selected box for darkness and choose the darkest
                selected = sorted(selected, key=lambda c: c[0])  # left -> right
                for opt_idx, sel in enumerate(selected[:choices]):
                    sx1, sy1, sx2, sy2 = sel[4], sel[5], sel[6], sel[7]
                    # clamp to image bounds
                    sx1 = max(0, int(sx1)); sy1 = max(0, int(sy1))
                    sx2 = min(img.shape[1]-1, int(sx2)); sy2 = min(img.shape[0]-1, int(sy2))
                    roi_box = gray[sy1:sy2, sx1:sx2]
                    mean_intensity = np.mean(roi_box) if roi_box.size > 0 else 255
                    total_bubbles += 1
                    # draw debug boxes and centroids
                    cv2.rectangle(debug_img, (sx1, sy1), (sx2, sy2), (0,255,0), 3)
                    # If dark enough, treat as filled
                    if mean_intensity < 200:
                        q_num = r_idx + 1 + col * rows
                        opt_letter = chr(65 + opt_idx)
                        results.append({"question": q_num, "answer": opt_letter})
                        cx = (sx1 + sx2)//2; cy = (sy1 + sy2)//2
                        cv2.circle(debug_img, (cx, cy), 6, (0,0,255), 2)

        # finish
        print(f"Processed {total_bubbles} bubbles (expected {cols*rows*choices})", file=sys.stderr)

        # Save debug image (public storage path style)
        debug_folder = os.path.join(os.getcwd(), "storage", "debug")
        os.makedirs(debug_folder, exist_ok=True)
        debug_path = os.path.join(debug_folder, f"debug_{filename}")
        cv2.imwrite(debug_path, debug_img)

        return {"file": filename, "answers": results, "debug": debug_path}

    except Exception as e:
        traceback.print_exc()
        return {"error": str(e)}


def main():
    try:
        base_folder = os.path.join(os.getcwd(), "storage", "app", "public", "exams")

        if len(sys.argv) > 1:
            img_path = sys.argv[1]
            img = cv2.imread(img_path)
            if img is None:
                print(json.dumps({"error": f"Cannot read image {img_path}"}))
                return
            filename = os.path.basename(img_path)
            result = detect_bubble_grid(img, filename)
            print(json.dumps(result))
        else:
            all_results = []
            for fname in os.listdir(base_folder):
                if fname.lower().endswith((".png", ".jpg", ".jpeg")):
                    path = os.path.join(base_folder, fname)
                    img = cv2.imread(path)
                    if img is not None:
                        all_results.append(detect_bubble_grid(img, fname))
            print(json.dumps({"batch_results": all_results}))

    except Exception as e:
        error_info = {"error": str(e), "traceback": traceback.format_exc()}
        print(json.dumps(error_info))
        sys.exit(1)


if __name__ == "__main__":
    main()

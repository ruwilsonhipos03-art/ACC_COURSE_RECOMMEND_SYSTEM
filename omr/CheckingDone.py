import cv2
import numpy as np
import sys
import os
import json
import traceback

def detect_bubble_grid(img, filename):
    gray = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)

    # Crop answer sheet area
    h, w = gray.shape
    top = int(h * 0.245)     # below header
    bottom = int(h * 0.76)   # above signature
    left = int(w * 0.12)     # left margin
    right = int(w * 0.925)   # right margin
    roi = gray[top:bottom, left:right]

    roi_h, roi_w = roi.shape
    cols, rows, choices = 4, 25, 5
    col_width = roi_w // cols
    row_height = roi_h // rows

    # ✅ Parameters to adjust
    FILL_THRESHOLD = 200
    shrink_y_factor = 0.13    # shrink vertically
    shrink_x_factor = 0.1     # shrink horizontally
    col_gap_factor = 0.03     # spacing between columns

    results = []
    debug_img = img.copy()
    total_bubbles = 0

    for col in range(cols):
        cx1 = left + col * col_width
        cx2 = left + (col + 1) * col_width

        # apply column gap
        gap = int(col_gap_factor * col_width)
        cx1 += gap
        cx2 -= gap

        # shrink horizontally
        cx1 += int(shrink_x_factor * col_width)
        cx2 -= int(shrink_x_factor * col_width)

        for row in range(rows):
            y1 = top + row * row_height
            y2 = top + (row + 1) * row_height

            # shrink vertically
            shrink_y = int(shrink_y_factor * row_height)
            y1 += shrink_y
            y2 -= shrink_y

            opt_width = (cx2 - cx1) // choices
            darkness = []

            for opt in range(choices):
                ox1 = cx1 + opt * opt_width
                ox2 = cx1 + (opt + 1) * opt_width

                # shrink inside each option box
                shrink_x = int(shrink_x_factor * opt_width)
                ox1 += shrink_x
                ox2 -= shrink_x

                bubble_roi = gray[y1:y2, ox1:ox2]
                mean_intensity = np.mean(bubble_roi)
                darkness.append((mean_intensity, (ox1, y1, ox2, y2)))

                # ✅ Draw green box for all bubbles
                cv2.rectangle(debug_img, (ox1, y1), (ox2, y2), (0, 255, 0), 1)
                total_bubbles += 1

            # ✅ Find darkest bubble
            chosen = min(darkness, key=lambda x: x[0])
            if chosen[0] < FILL_THRESHOLD:
                (bx1, by1, bx2, by2) = chosen[1]
                cx, cy = (bx1 + bx2) // 2, (by1 + by2) // 2
                cv2.circle(debug_img, (cx, cy), 8, (0, 0, 255), 2)

                q_num = row + 1 + col * rows   # 1..100
                opt_letter = chr(65 + darkness.index(chosen))  # A–E
                results.append({"question": q_num, "answer": opt_letter})

                cv2.putText(debug_img, f"{q_num}{opt_letter}",
                            (bx1, by1 - 5),
                            cv2.FONT_HERSHEY_SIMPLEX, 0.4,
                            (0, 0, 255), 1)

    # ✅ Send debug info to stderr (Laravel ignores it)
    print(f"Processed {total_bubbles} bubbles (expected {cols*rows*choices})", file=sys.stderr)

    # ✅ Save debug image
    debug_folder = os.path.join(os.getcwd(), "storage", "app", "public", "debug")
    os.makedirs(debug_folder, exist_ok=True)
    debug_path = os.path.join(debug_folder, f"debug_{filename}")
    cv2.imwrite(debug_path, debug_img)

    return {"file": filename, "answers": results, "debug": debug_path}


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
            print(json.dumps(result))   # ✅ JSON only
        else:
            all_results = []
            for fname in os.listdir(base_folder):
                if fname.lower().endswith((".png", ".jpg", ".jpeg")):
                    path = os.path.join(base_folder, fname)
                    img = cv2.imread(path)
                    if img is not None:
                        all_results.append(detect_bubble_grid(img, fname))

            print(json.dumps({"batch_results": all_results}))  # ✅ JSON only

    except Exception as e:
        error_info = {
            "error": str(e),
            "traceback": traceback.format_exc()
        }
        print(json.dumps(error_info))
        sys.exit(1)
    
    
def save_results(results, output_file="results.json"):
    if os.path.exists(output_file):
        with open(output_file, "r") as f:
            data = json.load(f)
    else:
        data = []

    data.append(results)

    with open(output_file, "w") as f:
        json.dump(data, f, indent=2)


if __name__ == "__main__":
    main()

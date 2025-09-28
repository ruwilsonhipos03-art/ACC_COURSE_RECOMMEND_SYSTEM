import cv2
import numpy as np

IMG_PATH = "sheet2.png"
OUT_PATH = "sheet2_detected_final.png"

def detect_bubble_grid(img):
    gray = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)

    # Crop answer sheet area
    h, w = gray.shape
    top = int(h * 0.245)     # below header
    bottom = int(h * 0.76)   # above signature
    left = int(w * 0.12)    # left margin
    right = int(w * 0.925)     # right margin
    roi = gray[top:bottom, left:right]

    roi_h, roi_w = roi.shape

    cols = 4
    rows = 25
    choices = 5

    col_width = roi_w // cols
    row_height = roi_h // rows

    out = img.copy()
    total_bubbles = 0

    # Intensity cutoff (tune if needed)
    FILL_THRESHOLD = 200

    # shrink factors (adjust these numbers)
    shrink_y_factor = 0.13   # shrink vertically
    shrink_x_factor = 0.1    # shrink horizontally
    col_gap_factor = 0.03   # extra spacing between columns (3% of col width)

    for col in range(cols):
        cx1 = left + col * col_width
        cx2 = left + (col + 1) * col_width

        # apply column gap
        gap = int(col_gap_factor * col_width)
        cx1 += gap
        cx2 -= gap

        # shrink horizontally to avoid overlap
        cx1 += int(shrink_x_factor * col_width)
        cx2 -= int(shrink_x_factor * col_width)

        for row in range(rows):
            y1 = top + row * row_height
            y2 = top + (row + 1) * row_height

            # shrink vertically to avoid tall boxes
            shrink_y = int(shrink_y_factor * row_height)
            y1 += shrink_y
            y2 -= shrink_y

            opt_width = (cx2 - cx1) // choices
            darkness = []

            for opt in range(choices):
                ox1 = cx1 + opt * opt_width
                ox2 = cx1 + (opt + 1) * opt_width

                # apply horizontal shrink inside each option box
                shrink_x = int(shrink_x_factor * opt_width)
                ox1 += shrink_x
                ox2 -= shrink_x

                bubble_roi = gray[y1:y2, ox1:ox2]
                mean_intensity = np.mean(bubble_roi)
                darkness.append((mean_intensity, (ox1, y1, ox2, y2)))

                # Draw green box
                cv2.rectangle(out, (ox1, y1), (ox2, y2), (0, 255, 0), 1)
                total_bubbles += 1

            # Find darkest bubble
            chosen = min(darkness, key=lambda x: x[0])
            if chosen[0] < FILL_THRESHOLD:  # only if filled
                (bx1, by1, bx2, by2) = chosen[1]
                cx, cy = (bx1 + bx2) // 2, (by1 + by2) // 2
                cv2.circle(out, (cx, cy), 8, (0, 0, 255), 2)

                # Label bubble with question + choice
                q_num = row + 1 + col * rows   # 1..100 across all cols
                opt_letter = chr(65 + darkness.index(chosen))  # A–E
                cv2.putText(out, f"{q_num}{opt_letter}", (bx1, by1 - 5),
                            cv2.FONT_HERSHEY_SIMPLEX, 0.4, (0, 0, 255), 1)

    print(f"✅ Processed {total_bubbles} bubbles (expected {cols*rows*choices})")
    return out

def main():
    img = cv2.imread(IMG_PATH)
    if img is None:
        raise FileNotFoundError(f"Image not found: {IMG_PATH}")

    out_img = detect_bubble_grid(img)
    cv2.imwrite(OUT_PATH, out_img)
    print(f"Saved → {OUT_PATH}")

if __name__ == "__main__":
    main()

import cv2
import os

video_folder = "videos"
output_folder = "photos"
seconds_between_photos = 3  # Grabs 1 photo every 3 seconds

os.makedirs(output_folder, exist_ok=True)

for filename in sorted(os.listdir(video_folder)):
    if filename.lower().endswith((".mov", ".mp4", ".avi")):
        video_path = os.path.join(video_folder, filename)
        route_name = os.path.splitext(filename)[0].lower()

        cap = cv2.VideoCapture(video_path)
        fps = cap.get(cv2.CAP_PROP_FPS)
        if not fps or fps == 0:
            print(f"Skipping {filename} (could not read video)")
            continue

        interval = max(1, int(fps * seconds_between_photos))
        frame_count = 0
        photo_num = 1

        print(f"Extracting from {filename}...")

        while cap.isOpened():
            ret, frame = cap.read()
            if not ret:
                break

            if frame_count % interval == 0:
                # Resize to 1280px wide so your website loads fast
                h, w = frame.shape[:2]
                if w > 1280:
                    scale = 1280 / w
                    frame = cv2.resize(frame, (1280, int(h * scale)))

                out_name = f"{route_name}_{photo_num}.jpg"
                out_path = os.path.join(output_folder, out_name)
                cv2.imwrite(out_path, frame, [cv2.IMWRITE_JPEG_QUALITY, 80])
                photo_num += 1

            frame_count += 1

        cap.release()
        print(f"Done: {photo_num - 1} photos saved for {route_name}")

print("All videos finished!")
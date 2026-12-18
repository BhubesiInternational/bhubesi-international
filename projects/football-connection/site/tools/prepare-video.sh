#!/usr/bin/env bash
# Prepares a video for the Football Connection gallery so it plays in every browser and phone:
#   H.264 video + AAC audio in MP4, "fast start" (starts playing before it has fully downloaded),
#   at most 1080p, plus a JPG cover taken a few seconds in.
# Usage:  tools/prepare-video.sh input.mov name-for-the-web
# Output: out/videos/name-for-the-web.mp4 and out/posters/name-for-the-web.jpg
# Upload both to public_html/media/videos and public_html/media/posters (FTP or cPanel File Manager),
# then choose the file in Management > Videos.
set -euo pipefail
if [ $# -lt 2 ]; then echo "Usage: $0 input-file web-name (letters, numbers and dashes)"; exit 1; fi
in="$1"; name="$(echo "$2" | tr 'A-Z' 'a-z' | sed -E 's/[^a-z0-9-]+/-/g; s/^-+|-+$//g')"
command -v ffmpeg >/dev/null || { echo "ffmpeg is not installed. See https://ffmpeg.org/download.html"; exit 1; }
mkdir -p out/videos out/posters
ffmpeg -hide_banner -loglevel warning -y -i "$in" \
  -c:v libx264 -preset slow -crf 23 -profile:v high -pix_fmt yuv420p \
  -vf "scale='min(1920,iw)':'min(1080,ih)':force_original_aspect_ratio=decrease,scale=trunc(iw/2)*2:trunc(ih/2)*2" \
  -c:a aac -b:a 128k -ac 2 -movflags +faststart "out/videos/$name.mp4"
dur=$(ffprobe -v error -show_entries format=duration -of csv=p=0 "out/videos/$name.mp4" | cut -d. -f1)
at=$(( dur > 8 ? 4 : 0 ))
ffmpeg -hide_banner -loglevel warning -y -ss "$at" -i "out/videos/$name.mp4" -frames:v 1 -update 1 -vf "scale=1280:-2" -q:v 3 "out/posters/$name.jpg"
printf 'Ready:\n  out/videos/%s.mp4 (%s)\n  out/posters/%s.jpg\nDuration: %d:%02d\n' "$name" "$(du -h "out/videos/$name.mp4" | cut -f1)" "$name" $((dur/60)) $((dur%60))

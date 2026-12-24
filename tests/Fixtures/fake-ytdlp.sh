#!/usr/bin/env bash
# Stands in for yt-dlp in the test suite: same flags, no network.
set -euo pipefail

url="${@: -1}"

if [[ " $* " == *" -J "* ]]; then
  cat <<JSON
{
  "_type": "video",
  "title": "Test clip",
  "uploader": "Sannara tests",
  "duration": 75,
  "thumbnail": "https://example.com/thumb.jpg",
  "extractor_key": "Youtube",
  "webpage_url": "$url",
  "formats": [
    {"format_id": "137", "ext": "mp4", "height": 1080, "vcodec": "avc1", "acodec": "none", "tbr": 4000, "filesize": 52428800},
    {"format_id": "136", "ext": "mp4", "height": 720, "vcodec": "avc1", "acodec": "none", "tbr": 2000, "filesize": 26214400},
    {"format_id": "135", "ext": "mp4", "height": 480, "vcodec": "avc1", "acodec": "none", "tbr": 1000, "filesize": 13107200},
    {"format_id": "134", "ext": "mp4", "height": 360, "vcodec": "avc1", "acodec": "none", "tbr": 600, "filesize": 6553600},
    {"format_id": "140", "ext": "m4a", "vcodec": "none", "acodec": "mp4a", "abr": 128, "filesize": 1048576}
  ]
}
JSON
  exit 0
fi

template=""
previous=""
for argument in "$@"; do
  if [[ "$previous" == "-o" ]]; then template="$argument"; fi
  previous="$argument"
done

directory=$(dirname "$template")
mkdir -p "$directory"

printf '[download]   0.0%% of 10.00MiB at 1.00MiB/s ETA 00:10\n'
printf '[download]  50.0%% of 10.00MiB at 2.00MiB/s ETA 00:05\n'
printf '[download] 100.0%% of 10.00MiB at 2.50MiB/s ETA 00:00\n'
head -c 2048 /dev/urandom > "$directory/test-clip.mp4"
printf '[download] 100%% of 10.00MiB in 00:04\n'

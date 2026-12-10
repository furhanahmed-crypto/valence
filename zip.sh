#!/bin/sh
# Builds valence-sections.zip for upload in WP Admin → Plugins → Add New → Upload.
cd "$(dirname "$0")" || exit 1
rm -f valence-sections.zip
zip -rq valence-sections.zip valence-sections -x "*.DS_Store" "valence-sections/sections/_template.php"
echo "Created: $(pwd)/valence-sections.zip"

#!/bin/bash

# Source directory
SOURCE="/home/spored/spored/hosts/spored.tv/static/imdb/"

# Destination directory
DESTINATION="/home/spored/s.spored.tv/imdb/"

# Perform rsync
rsync -av --progress --remove-source-files "$SOURCE" "$DESTINATION"
find "$SOURCE" -type d -empty -delete

# Print completion message
echo "Files successfully synced from $SOURCE to $DESTINATION"

# make dir back
mkdir "/home/spored/spored/hosts/spored.tv/static/imdb/"
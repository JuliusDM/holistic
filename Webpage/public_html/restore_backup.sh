#!/bin/bash
# Restore content.json from git history

cd /Users/jonasharju/Desktop/Spinel/holistic
git show b1fc3dc:Webpage/public_html/content/content.json > Webpage/public_html/content/content.json
echo "✅ Content restored from initial commit"

Write URLs into a textfile named `trackers.txt`, each in a separate line; it may contain empty lines in between.  \
Run this script which reads this textfile from its same directory.  \
The URLs get sorted, grouped by the same host, and the output will contain an empty line between each group.  \
This output format should be suitable for BitTorrent clients like qBittorrent.  \
You may forward the output into a new textfile, e.g. running: `php prettytrackers.php > trackers_new.txt`

const FILE_EXT = ".jpg"; // Change to ".png" if your files inside pics/ are PNGs
const campusRoutes = {};

function photoPath(num) {
  const padded = num < 10 ? "0" + num : "" + num;
  return `pics/${padded}${FILE_EXT}`;
}

function addPath(ids, label, x1, y1, x2, y2) {
  const count = ids.length;
  ids.forEach((id, i) => {
    const t = count === 1 ? 0 : i / (count - 1);
    const key = String(id);
    campusRoutes[key] = {
      id: key,
      name: `${label} (#${id})`,
      photo: photoPath(id),
      mapX: +(x1 + (x2 - x1) * t).toFixed(1),
      mapY: +(y1 + (y2 - y1) * t).toFixed(1)
    };
  });
}

function range(start, end) {
  const arr = [];
  for (let i = start; i <= end; i++) arr.push(i);
  return arr;
}

// --- ALL CAMPUS SPOTS (Photos 8 and 37 removed) ---
addPath(range(1, 7),     "Main Gate Entrance",            33.5, 38.0, 39.0, 44.3);
addPath(range(9, 15),    "Aircraft Model / Pattanagere",  32.5, 42.5, 24.0, 55.0);
addPath(range(16, 24),   "Global Village / Gymnatorium",  26.5, 59.0, 41.5, 77.5);
addPath(range(25, 32),   "Kriya Kalpa / RV Univ Road",    39.5, 48.0, 43.2, 55.5);
addPath(range(33, 36),   "Telecom Dept South",            43.8, 57.0, 48.0, 56.5);
addPath(range(38, 39),   "Parking to Medical Centre",     42.2, 44.0, 44.0, 43.0);
addPath(range(40, 43),   "Krishna Hostel Road",           45.8, 45.5, 48.2, 49.2);
addPath(range(44, 50),   "Medical Centre / Sports Block", 46.5, 45.8, 51.5, 38.5);
addPath(range(51, 54),   "Krishna Hostel to Telecom",     49.0, 50.5, 51.8, 54.5);
addPath(range(55, 61),   "Cognitive Centre / Cauvery",    52.5, 55.5, 59.5, 47.5);
addPath(range(62, 65),   "Cauvery East Road",             61.2, 48.8, 65.0, 52.5);
addPath(range(67, 70),   "Back Gate Entrance",            75.5, 48.5, 71.5, 56.0);
addPath(range(71, 76),   "Diamond Jubilee Hostel North",  69.5, 58.2, 62.8, 58.2);
addPath(range(77, 80),   "RVU A Block / Hostel Road",     62.2, 60.5, 62.5, 71.5);
addPath(range(81, 84),   "RVU F Block Path",              62.2, 70.5, 61.5, 69.0);
addPath(range(85, 89),   "Chamundi Hostel / RVU Block",   61.0, 68.5, 57.8, 75.5);
addPath(range(90, 100),  "RVU A Block - RVU Block",       60.2, 68.0, 54.8, 64.2);
addPath(range(101, 106), "RVU Block Main Road",           53.5, 65.0, 50.0, 75.0);
addPath(range(107, 110), "New Library South Bend",        49.2, 76.0, 45.5, 76.5);
addPath(range(111, 116), "CS Lab / New Library West",     44.5, 76.0, 42.5, 68.5);
addPath(range(117, 121), "New Library North",             44.0, 65.5, 47.5, 63.0);
addPath(range(123, 125), "Telecom to Library Path",       47.0, 60.5, 46.8, 68.0);
addPath(range(126, 131), "New Library East",              46.5, 72.5, 50.0, 62.5);
addPath(range(132, 138), "Telecom / RVU A Block",         50.8, 60.0, 53.5, 58.5);
<!-- <?php
$block = $_GET['block'] ?? 'dharma';
$type = $block . "typical";
$floor = $_GET['floor'] ?? '2';
?>

<script>
document.querySelectorAll("polygon").forEach(poly => {
  poly.addEventListener("click", function () {
    const flat = this.getAttribute("data-name");

    window.location.href = `details.php?type=<?php echo $type; ?>&unitName=${flat}`;
  });
});
</script> -->

<?php
$block = $_GET['block'] ?? 'dharma';
$type = $block . "typical";
$floor = $_GET['floor'] ?? '2';
?>
<?php
function getOrdinal($num) {
  if ($num == 1) return "st";
  if ($num == 2) return "nd";
  if ($num == 3) return "rd";
  return "th";
}
?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title><?php echo ucfirst($block); ?> - Typical Floor</title>

  <style>
    body {
      margin: 0;
      background-color: #f0e1d1;
      font-family: Arial;
    }

    .image-container {
      position: relative;
      width: 100%;
      height: 100vh;
    }

    .image-container img {
      width: 100%;
      height: 100%;
      object-fit: fill;
    }

    .overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
    }

    .overlay polygon {
      fill: rgba(255,255,255,0);
      cursor: pointer;
      transition: 0.2s;
    }

    .overlay polygon:hover {
      fill: rgba(199,167,133,0.5);
      stroke: #fff;
      stroke-width: 2;
    }
  </style>
</head>

<body>

<div class="image-container">

  <!-- 🔥 TYPICAL FLOOR IMAGE -->
  <img src="Dharma-Typical-Floor-Resize.png" alt="Typical Floor Plan">

  <!-- 🔥 SVG FLATS -->
 <svg class="overlay" viewBox="0 0 1600 900" preserveAspectRatio="none">
        <!-- ✅ YOUR EXACT TYPICAL FLOOR COORDINATES - 13 UNITS -->
        <polygon points="363,37,230,37,230,49,220,37,218,58,182,58,170,37,158,127,168,146,148,146,144,203,150,213,146,260,161,287,363,283,375,64" data-name="10" data-apartments="3BHK | 1890 Sft" data-size="2300 Sft" data-flats="West Facing"></polygon>
        <polygon points="321,355,137,355,136,365,148,382,144,419,130,419,139,432,120,429,114,495,123,501,119,547,136,567,322,564,335,377" data-name="9" data-apartments="2BHK | 1300 Sft" data-size="2200 Sft" data-flats="West Facing"></polygon>
        <polygon points="304,610,175,612,174,623,131,623,114,610,105,689,114,699,96,697,88,773,98,778,90,846,109,856,213,856,211,884,218,889,301,889,318,624" data-name="8" data-apartments="3BHK | 1545 Sft" data-size="2100 Sft" data-flats="West Facing"></polygon>
        <polygon points="609,609,481,612,481,622,431,622,418,619,406,843,413,853,413,882,417,887,500,887,500,855,611,853,611,777,635,777,635,692,613,694,615,624" data-name="7" data-apartments="3BHK | 1545 Sft" data-size="2400 Sft" data-flats="East Facing"></polygon>
        <polygon points="615,355,492,353,492,369,461,370,452,356,431,357,424,547,434,564,616,562,618,500,640,500,640,431,622,431,620,372" data-name="6" data-apartments="2BHK | 1300 Sft" data-size="2200 Sft" data-flats="East Facing"></polygon>
        <polygon points="425,35,416,193,425,217,622,215,626,61,620,35,478,35,476,54,437,54" data-name="11" data-apartments="2BHK | 1315 Sft" data-size="1800 Sft" data-flats="North Facing"></polygon>
        <polygon points="875,35,732,35,732,55,687,55,681,34,678,192,680,216,881,215" data-name="12" data-apartments="2BHK | 1315 Sft" data-size="2300 Sft" data-flats="North Facing"></polygon>
        <polygon points="1132,34,987,32,982,55,940,55,937,34,933,58,937,215,1135,212,1142,189" data-name="13" data-apartments="2BHK | 1315 Sft" data-size="2200 Sft" data-flats="North Facing"></polygon>
        <polygon points="1388,32,1307,32,1302,45,1299,33,1237,32,1233,42,1234,53,1196,53,1194,32,1183,60,1199,279,1396,279,1412,255,1406,207,1411,208,1415,197,1409,138,1391,138,1398,122" data-name="1" data-apartments="3BHK | 1890 Sft" data-size="1900 Sft" data-flats="East Facing"></polygon>
        <polygon points="1420,350,1296,351,1288,367,1241,367,1238,351,1225,371,1238,560,1423,560,1440,542,1435,497,1442,495,1443,488,1439,426,1420,426,1429,413" data-name="2" data-apartments="2BHK | 1300 Sft" data-size="2200 Sft" data-flats="East Facing"></polygon>
        <polygon points="1124,353,943,352,939,372,940,428,919,428,922,504,941,506,943,562,1125,562,1136,543" data-name="5" data-apartments="2BHK | 1300 Sft" data-size="150 Sft" data-flats="West Facing"></polygon>
        <polygon points="1138,610,1012,608,1006,620,953,621,951,610,946,622,947,692,924,693,926,775,948,776,951,850,1059,851,1061,884,1148,884,1146,851,1153,841" data-name="4" data-apartments="3BHK | 1545 Sft" data-size="2300 Sft" data-flats="West Facing"></polygon>
        <polygon points="1446,605,1316,608,1306,620,1259,620,1257,607,1242,622,1259,884,1347,882,1346,851,1452,851,1470,840,1463,774,1469,774,1471,766,1463,690,1446,690,1453,682" data-name="3" data-apartments="3BHK | 1545 Sft" data-size="2500 Sft" data-flats="East Facing"></polygon>
      </svg>
    <div class="info-box" id="infoBox"></div>
    
</div>
<div class="project-card" id="projectCard">

  <div class="card-header" onclick="toggleCard()">
    <h3 class="card-title">
      <?= ucfirst($block) ?> Block
    </h3>
    <button class="toggle-btn" id="toggleBtn">−</button>
  </div>

  <div class="card-content" id="cardContent">

    <div class="project-title">
      <?= $floor ?><?= getOrdinal($floor) ?> Floor Layout Details
    </div>

    <div class="project-stats">

      <div class="stat-item">
        <span class="stat-number">13</span>
        <div class="stat-label">Units</div>
      </div>

      <div class="stat-divider"></div>

      <div class="stat-item">
        <span class="stat-number">3 & 2 BHK</span>
        <div class="stat-label">Apartments</div>
      </div>

      <div class="stat-divider"></div>

      <div class="stat-item">
        <span class="stat-number">1300 - 1890</span>
        <div class="stat-label">Sft Range</div>
      </div>

    </div>

  </div>
</div>
<style>
    .info-box {
  position: absolute;
  display: none;
  background: rgba(61,35,20,0.95);
  color: #fff;
  padding: 10px 14px;
  border-radius: 10px;
  border: 2px solid #c7a785;
  font-size: 14px;
  z-index: 9999;
  pointer-events: none;
}

.tooltip-card {
  line-height: 1.4;
}

.flat-no {
  font-size: 20px;
  font-weight: bold;
  color: #e5c9a3;
}

.flat-info {
  font-size: 13px;
}

.flat-facing {
  font-size: 13px;
  color: #ddd;
}
</style>
<!-- <script>
// document.addEventListener("DOMContentLoaded", function () {
//   document.querySelectorAll("polygon").forEach(poly => {
//     poly.addEventListener("click", function () {
//       const flat = this.getAttribute("data-name");

//     //   window.location.href = `details.php?type=<?php echo $type; ?>&unitName=${flat}`;
//     window.location.href = `details.php?type=<?php echo $type; ?>&floor=<?php echo $floor; ?>&unitName=${flat}`;
//     });
//   });
// });
document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll("polygon").forEach(poly => {
    poly.addEventListener("click", function () {

      const flat = parseInt(this.getAttribute("data-name"));
      const floor = parseInt("<?php echo $floor; ?>");

      const fullFlatNumber = (floor * 100) + flat;

      window.location.href = `details.php?type=<?php echo $type; ?>&unitName=${fullFlatNumber}`;

    });
  });
});
</script> -->
<script>
const flatData = {

  10: { apt: "3BHK | 1890 Sft", size: "2300 Sft", facing: "West Facing" },
  9: { apt: "2BHK | 1300 Sft", size: "2200 Sft", facing: "West Facing" },
  8: { apt: "3BHK | 1545 Sft", size: "2100 Sft", facing: "West Facing" },
  7: { apt: "3BHK | 1545 Sft", size: "2400 Sft", facing: "East Facing" },
  6: { apt: "2BHK | 1300 Sft", size: "2200 Sft", facing: "East Facing" },
  11: { apt: "2BHK | 1315 Sft", size: "1800 Sft", facing: "North Facing" },
  12: { apt: "2BHK | 1315 Sft", size: "2300 Sft", facing: "North Facing" },
  13: { apt: "2BHK | 1315 Sft", size: "2200 Sft", facing: "North Facing" },
  1: { apt: "3BHK | 1890 Sft", size: "1900 Sft", facing: "East Facing" },
  2: { apt: "2BHK | 1300 Sft", size: "2200 Sft", facing: "East Facing" },
  5: { apt: "2BHK | 1300 Sft", size: "150 Sft", facing: "West Facing" },
  4: { apt: "3BHK | 1545 Sft", size: "2300 Sft", facing: "West Facing" },
  3: { apt: "3BHK | 1545 Sft", size: "2500 Sft", facing: "East Facing" }

};
document.addEventListener("DOMContentLoaded", function () {

  const infoBox = document.getElementById("infoBox");

  document.querySelectorAll("polygon").forEach(poly => {

    // 🔥 HOVER START
    poly.addEventListener("mousemove", function(e) {

      const baseFlat = parseInt(this.getAttribute("data-name"));
      const floor = parseInt("<?php echo $_GET['floor'] ?? 2; ?>");

      const fullFlat = (floor * 100) + baseFlat;

      const data = flatData[baseFlat];

      infoBox.style.display = "block";
      infoBox.style.left = (e.pageX + 15) + "px";
      infoBox.style.top = (e.pageY - 20) + "px";

      infoBox.innerHTML = `
        <div class="tooltip-card">
          <div class="flat-no">${fullFlat}</div>
          <div class="flat-info">${data.apt}</div>
          <div class="flat-facing">${data.facing}</div>
        </div>
      `;

      // 🔥 highlight polygon
    });

    poly.addEventListener("mouseleave", function() {
      infoBox.style.display = "none";

      this.style.fill = "rgba(255,255,255,0)";
    });

    // 🔥 CLICK (your existing logic)
    poly.addEventListener("click", function () {
      const flat = parseInt(this.getAttribute("data-name"));
      const floor = parseInt("<?php echo $_GET['floor'] ?? 2; ?>");

      const fullFlatNumber = (floor * 100) + flat;

      window.location.href = `details.php?type=<?php echo $type; ?>&unitName=${fullFlatNumber}`;
    });

  });
});
</script>
<script>
function toggleCard() {
  const content = document.getElementById("cardContent");
  const btn = document.getElementById("toggleBtn");

  content.classList.toggle("collapsed");

  btn.innerHTML = content.classList.contains("collapsed") ? "+" : "−";
}
</script>
<style>
  .project-card {
      position: fixed; /* Changed from absolute to fixed */
      bottom: 20px;    /* Bottom of viewport */
      right: 20px;     /* Right of viewport */
      background: linear-gradient(135deg, #2c1810 0%, #1a0f08 100%);
      color: #fff;
      border-radius: 20px;
      width: 400px;    /* Fixed width */
      font-family: 'Roboto';
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6);
      border: 2px solid #c7a785;
      z-index: 1002;
      overflow: hidden;
      transition: all 0.4s ease;
    }

    .card-header {
      background: linear-gradient(135deg, #c7a785 0%, #b8956f 100%);
      color: #2c1810;
      padding: 3px 10px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .card-header:hover {
      background: linear-gradient(135deg, #d4b893 0%, #c5a27d 100%);
    }

    .card-title {
      font-size: 1.1rem;
      font-weight: bold;
      margin: 0;
    }

    .toggle-btn {
      background: none;
      border: none;
      font-size: 1.5rem;
      color: #2c1810;
      cursor: pointer;
      width: 30px;
      height: 30px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
    }

    .toggle-btn:hover {
      background: rgba(44, 24, 16, 0.1);
      transform: scale(1.1);
    }

    .card-content {
      padding: 10px;
      transition: all 0.4s ease;
      max-height: 300px;
      opacity: 1;
    }

    .card-content.collapsed {
      max-height: 0;
      padding: 0 2rem;
      opacity: 0;
      overflow: hidden;
    }

    .project-title {
      font-size: 1.4rem;
      font-weight: bold;
      margin-bottom: 0.5rem;
      color: #c7a785;
    }

    .project-location {
      font-size: 1rem;
      margin-bottom: 0.8rem;
      color: #e6d4c1;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .location-icon {
      font-size: 0.9rem;
    }

    .project-tagline {
      font-size: 15px;
      font-style: italic;
      margin-bottom: 0.5rem;
      color: #d4b893;
      font-weight: 500;
    }

    .project-stats {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .stat-item {
      text-align: left;
      padding: 5px 15px;
    }

    .stat-number {
      font-size: 15px;
      font-weight: bold;
      color: #c7a785;
      display: block;
    }

    .stat-label {
      font-size: 15px;
      color: #b8a898;
      margin-top: 0.3rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .stat-divider {
      width: 1px;
      height: 45px;
      background: linear-gradient(to bottom, transparent, #c7a785, transparent);
      opacity: 0.6;
    }

    .card-footer {
      padding: 0 2rem 1.5rem;
      border-top: 1px solid rgba(199, 167, 133, 0.2);
      margin-top: 0.5rem;
      padding-top: 1rem;
    }

    .feature-pills {
      display: flex;
      gap: 0.5rem;
      flex-wrap: wrap;
    }

    .pill {
      background: rgba(199, 167, 133, 0.2);
      color: #c7a785;
      padding: 0.3rem 0.8rem;
      border-radius: 15px;
      font-size: 0.75rem;
      border: 1px solid rgba(199, 167, 133, 0.3);
    }

    /* RESPONSIVE DESIGN */
    @media (max-width: 768px) {
      
      
      /* âœ… RESPONSIVE PROJECT CARD */
      .project-card {
        bottom: 10px;
        right: 10px;
        left: 10px;  /* Full width on mobile */
        width: auto; /* Auto width on mobile */
      }
      
      .card-content {
        padding: 1.5rem;
      }
      
      .project-stats {
        gap: 1rem;
      }
      
      .stat-number {
        font-size: 1.2rem;
      }
    }

    @media (max-width: 480px) {
      
      
      .project-title {
        font-size: 1.2rem;
      }
      
      .project-stats {
        flex-direction: column;
        gap: 1rem;
      }
      
      .stat-divider {
        width: 100%;
        height: 1px;
        background: linear-gradient(to right, transparent, #c7a785, transparent);
      }

      .card-content {
        padding: 1rem;
      }
    }
</style>
<!-- <script type="text/javascript" src="https://ssbuilders.in/Indraprastha.ar/wp-content/themes/builderstheme/js/krishnatypicalfloordetails.js?ver=1" id="krishnatypicalfloordetails.js-js"></script> -->
</body>
</html>
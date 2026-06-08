<!-- <?php
$block = $_GET['block'] ?? 'krishna';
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
$block = $_GET['block'] ?? 'sahadeva';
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
  <img src="SahadevaAll.png" alt="Typical Floor Plan">

  <!-- 🔥 SVG FLATS -->
  <svg class="overlay" viewBox="0 0 1600 900" preserveAspectRatio="none">
        <!-- Unit 1 -->
        <polygon points="321,336,188,336,185,361,95,362,75,337,76,320,66,320,45,295,62,295,68,241,55,220,85,218,95,135,174,134,185,148,188,132,263,132,263,135,335,134,349,163,338,337" data-name="9" data-apartments="3BHK | 1890 Sft" data-size="2100-2500 Sft" data-flats="West Facing"></polygon>

        <!-- Unit 2 -->
        <polygon points="317,442,64,444,59,482,25,480,41,497,34,559,16,561,40,579,52,581,41,667,61,681,136,681,134,709,141,715,223,715,228,681,315,680,331,466" data-name="1" data-apartments="3BHK | 1840 Sft" data-size="2100-2500 Sft" data-flats="East Facing"></polygon>

        <!-- Unit 3 -->
        <polygon points="529,458,523,443,383,444,369,663,380,680,452,680,449,709,454,714,517,713,519,680,596,677,601,461,594,442,591,456" data-name="2" data-apartments="3BHK | 1760 Sft" data-size="2100-2500 Sft" data-flats="East Facing"></polygon>

        <!-- Unit 4 -->
        <polygon points="633,196,557,196,558,191,483,194,483,211,475,209,475,198,396,198,384,405,396,425,633,421,637,223" data-name="8" data-apartments="3BHK | 1760 Sft" data-size="2100-2500 Sft" data-flats="West Facing"></polygon>

        <!-- Unit 5 -->
        <polygon points="801,442,661,442,657,663,663,678,734,680,734,712,799,712,800,678,878,677,878,660,872,456,872,441,871,455,803,455" data-name="3" data-apartments="3BHK | 1545 Sft" data-size="2100-2500 Sft" data-flats="East Facing"></polygon>

        <!-- Unit 6 -->
        <polygon points="1183,439,941,439,936,477,940,676,1026,677,1026,710,1102,709,1104,676,1187,677,1199,659,1190,514,1182,514,1177,458" data-name="4" data-apartments="3BHK | 1545 Sft" data-size="2100-2500 Sft" data-flats="East Facing"></polygon>

        <!-- Unit 7 -->
        <polygon points="1233,194,1152,194,1152,208,1143,209,1142,189,1070,189,1069,194,996,195,991,220,1001,418,1248,420,1238,264,1228,263,1225,216" data-name="7" data-apartments="3BHK | 1760 Sft" data-size="2100-2500 Sft" data-flats="West Facing"></polygon>
        

        <!-- Unit 8 -->
        <polygon points="1435,141,1432,126,1357,126,1357,130,1292,129,1276,157,1293,353,1536,353,1555,328,1543,227,1570,196,1555,198,1548,150,1560,127,1447,127,1447,140" data-name="6" data-apartments="3BHK | 1890 Sft" data-size="2100-2500 Sft" data-flats="West Facing"></polygon>

        <!-- Unit 9 -->
        <polygon points="1528,438,1251,439,1237,462,1252,674,1340,677,1341,709,1415,709,1422,702,1420,674,1500,675,1522,658,1510,537,1536,513,1522,511,1515,455" data-name="5" data-apartments="3BHK | 1890 Sft" data-size="2100-2500 Sft" data-flats="East Facing"></polygon>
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
        <span class="stat-number">9</span>
        <div class="stat-label">Units</div>
      </div>

      <div class="stat-divider"></div>

      <div class="stat-item">
        <span class="stat-number">3 BHK</span>
        <div class="stat-label">Apartments</div>
      </div>

      <div class="stat-divider"></div>

      <div class="stat-item">
        <span class="stat-number">1545 - 1890</span>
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
<script>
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
</script>
<script>
const flatData = {

  1: {
    apt: "3BHK | 1840 Sft",
    size: "2100-2500 Sft",
    facing: "East Facing"
  },

  2: {
    apt: "3BHK | 1760 Sft",
    size: "2100-2500 Sft",
    facing: "East Facing"
  },

  3: {
    apt: "3BHK | 1545 Sft",
    size: "2100-2500 Sft",
    facing: "East Facing"
  },

  4: {
    apt: "3BHK | 1545 Sft",
    size: "2100-2500 Sft",
    facing: "East Facing"
  },

  5: {
    apt: "3BHK | 1890 Sft",
    size: "2100-2500 Sft",
    facing: "East Facing"
  },

  6: {
    apt: "3BHK | 1890 Sft",
    size: "2100-2500 Sft",
    facing: "West Facing"
  },

  7: {
    apt: "3BHK | 1760 Sft",
    size: "2100-2500 Sft",
    facing: "West Facing"
  },

  8: {
    apt: "3BHK | 1760 Sft",
    size: "2100-2500 Sft",
    facing: "West Facing"
  },

  9: {
    apt: "3BHK | 1890 Sft",
    size: "2100-2500 Sft",
    facing: "West Facing"
  }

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
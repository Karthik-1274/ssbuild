<!-- <?php
$block = $_GET['block'] ?? 'krishna';
$type = $block . "1st";
?>

<!DOCTYPE html>
<html>
<head>
  <title><?php echo ucfirst($block); ?> - 1st Floor</title>

  <style>
    body {
      margin: 0;
      background: #000;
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


  <img src="Krishna-1st-floor.png" alt="1st Floor Plan">

 
  <svg class="overlay" viewBox="0 0 1600 900" preserveAspectRatio="none">

   
    <polygon 
      points="520,11,367,13,365,37,264,39,252,13,126,13,92,340,116,368,180,369,428,367,431,337,506,333,522,333,531,52"
      data-name="104">
    </polygon>

  
    <polygon 
      points="502,498,76,498,38,878,66,891,499,887,514,522"
      data-name="103">
    </polygon>

   
    <polygon 
      points="999,495,599,497,588,875,595,888,1002,885,1011,871"
      data-name="102">
    </polygon>


    <polygon 
      points="1487,490,1094,495,1083,521,1100,882,1534,882,1562,868,1529,584,1498,584,1494,566,1477,576,1473,515"
      data-name="101">
    </polygon>

    
    <polygon 
      points="728,97,606,97,599,429,601,458,996,454,982,94,975,119,873,118,871,94,835,95,837,119,729,121"
      data-name="105">
    </polygon>

  </svg>

</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll("polygon").forEach(poly => {
    poly.addEventListener("click", function () {
      const flat = this.getAttribute("data-name");

      window.location.href = `details.php?type=<?php echo $type; ?>&unitName=${flat}`;
    });
  });
});
</script>

</body>
</html> -->

<?php
$block = $_GET['block'] ?? 'bhima';
$type = $block . "1st";
?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title><?php echo ucfirst($block); ?> - 1st Floor</title>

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

/* SVG */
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
  fill: rgba(199,167,133,.35);
  stroke: #fff;
  stroke-width: 3;
}

/* 🔥 Tooltip */
/* .info-box {
  position: absolute;
  display: none;
  z-index: 1000;
  pointer-events: none;

  background: rgba(61,35,20,.95);
  color: #fff;
  padding: 10px;
  border-radius: 10px;
  border: 2px solid #c7a785;

  font-size: 13px;
} */

/* 🔥 Bottom Card */
.project-card {
  position: absolute;
  bottom: 20px;
  right: 20px;
  background: #1a0f08;
  color: #fff;
  border-radius: 10px;
  padding: 15px;
  border: 2px solid #c7a785;
  width: 280px;
}

.project-title {
  font-size: 18px;
  color: #c7a785;
  margin-bottom: 10px;
}

.project-stats {
  display: flex;
  gap: 10px;
}

.stat-item {
  font-size: 13px;
}

.stat-number {
  font-weight: bold;
}
</style>
</head>

<body>

<div class="image-container">

  <!-- IMAGE -->
  <img src="Bhima1stFloor.png">

  <!-- SVG -->
  <!-- <svg class="overlay" viewBox="0 0 1600 900">

    <polygon points="520,11,367,13,365,37,264,39,252,13,126,13,92,340,116,368,180,369,428,367,431,337,506,333,522,333,531,52"
      data-name="104"
      data-apartments="3.5BHK | 2360 Sft"
      data-facing="West Facing"></polygon>

    <polygon points="502,498,76,498,38,878,66,891,499,887,514,522"
      data-name="103"
      data-apartments="3.5BHK | 2360 Sft"
      data-facing="East Facing"></polygon>

    <polygon points="999,495,599,497,588,875,595,888,1002,885,1011,871"
      data-name="102"
      data-apartments="3.5BHK | 2220 Sft"
      data-facing="East Facing"></polygon>

    <polygon points="1487,490,1094,495,1083,521,1100,882,1534,882,1562,868,1529,584,1498,584,1494,566,1477,576,1473,515"
      data-name="101"
      data-apartments="3.5BHK | 2260 Sft"
      data-facing="East Facing"></polygon>

    <polygon points="728,97,606,97,599,429,601,458,996,454,982,94,975,119,873,118,871,94,835,95,837,119,729,121"
      data-name="105"
      data-apartments="3.5BHK | 2220 Sft"
      data-facing="West Facing"></polygon>

  </svg> -->
    <svg class="overlay" viewBox="0 0 1600 900" preserveAspectRatio="none">
        <polygon points="86,576,76,666,91,679,83,740,66,745,61,826,81,841,309,836,324,576,163,574,163,586,105,586" data-name="108" data-apartments="3BHK | 1750 Sft" data-flats="West Facing"></polygon>

        <polygon points="427,577,410,832,422,839,650,837,655,594,648,574,540,575,505,575,501,587,439,587" data-name="107" data-apartments="3BHK | 1750 Sft" data-flats="East Facing"></polygon>

        <polygon points="115,291,106,370,118,389,113,436,98,441,91,517,108,536,331,532,344,301,329,291,190,290,186,305,132,305" data-name="109" data-apartments="3BHK | 1705 Sft" data-flats="West Facing"></polygon>

        <polygon points="528,355,496,355,488,343,437,343,429,514,442,536,653,532,658,370,653,340,530,338" data-name="106" data-apartments="3BHK | 1315 Sft" data-flats="East Facing"></polygon>

        <polygon points="211,37,160,37,145,18,135,96,142,113,140,158,125,162,120,234,135,263,344,258,361,52,346,18,216,18" data-name="110" data-apartments="3BHK | 1790 Sft " data-flats="West Facing"></polygon>
	        <polygon points="469,37,420,36,410,19,393,232,407,257,615,254,622,39,615,18,543,19,543,35,483,36,476,18" data-name="111" data-apartments="3BHK | 1820 Sft" data-flats="North Facing"></polygon>

        <polygon points="710,34,682,34,677,19,672,230,676,254,885,254,888,233,882,16,810,17,810,36,742,35,742,35,742,35,742,20,741,35" data-name="112" data-apartments="3BHK | 1820 Sft" data-flats="North Facing"></polygon>

        <polygon points="948,37,940,14,936,41,944,254,1161,254,1161,227,1150,17,1078,18,1068,36,1018,35,1010,17,1002,36,951,36" data-name="113" data-apartments="3BHK | 1820 Sft" data-flats="North Facing"></polygon>

        <polygon points="1278,16,1266,35,1212,35,1212,12,1196,47,1212,255,1425,256,1437,229,1429,155,1417,155,1414,109,1425,89,1414,16" data-name="101" data-apartments="3BHK | 1790 Sft" data-flats="North Facing"></polygon>

        <polygon points="1231,303,1293,303,1301,287,1441,287,1452,361,1441,380,1445,431,1456,435,1468,508,1449,531,1235,528,1219,308,1231,288" data-name="102" data-apartments="3BHK | 1705 Sft" data-flats="East Facing"></polygon>

        <polygon points="1250,568,1254,580,1317,580,1328,572,1468,571,1483,660,1468,668,1476,730,1487,738,1499,823,1480,831,1250,835,1235,588" data-name="103" data-apartments="3BHK | 1750 Sft" data-flats="East Facing"></polygon>

        <polygon points="909,574,909,687,913,834,1142,834,1150,819,1134,572,990,571,983,585,917,585" data-name="104" data-apartments="3BHK | 1750 Sft" data-flats="West Facing"></polygon>

        <polygon points="998,337,994,352,963,352,959,341,901,341,905,504,905,531,1118,531,1130,511,1122,338" data-name="105" data-apartments="3BHK | 1315 Sft" data-flats="West Facing"></polygon>
      </svg>    
  <!-- Tooltip -->
  <div class="info-box" id="infoBox"></div>

  <!-- Bottom Card -->
  <!-- <div class="project-card">
    <div class="project-title">1st Floor - Krishna Block</div>

    <div class="project-stats">
      <div class="stat-item"><b>5</b><br>Units</div>
      <div class="stat-item"><b>3.5BHK</b><br>Apartments</div>
      <div class="stat-item"><b>2220 - 2360</b><br>Sft</div>
    </div>
  </div> -->
<div class="project-card" id="projectCard">

  <div class="card-header" onclick="toggleCard()">
    <h3 class="card-title" id="floorTitle">1st Floor Layout</h3>
    <button class="toggle-btn" id="toggleBtn">−</button>
  </div>

  <div class="card-content" id="cardContent">

    <div class="project-title" id="floorName">
      1st Floor - Krishna Block
    </div>

    <div class="project-location">
      <span id="floorInfo">1st Floor Layout Details</span>
    </div>

    <div class="project-stats">

      <div class="stat-item">
        <span class="stat-number">13</span>
        <div class="stat-label">Units</div>
      </div>

      <div class="stat-divider"></div>

      <div class="stat-item">
        <span class="stat-number">3 BHK</span>
        <div class="stat-label">Apartments</div>
      </div>

      <div class="stat-divider"></div>

      <div class="stat-item">
        <span class="stat-number">1315 - 1820</span>
        <div class="stat-label">Sft Range</div>
      </div>

    </div>

  </div>
</div>
</div>

<script>
const infoBox = document.getElementById("infoBox");

document.querySelectorAll("polygon").forEach(poly => {

  // 🔥 HOVER
  poly.addEventListener("mousemove", function(e) {
    const name = this.dataset.name;
    const apt = this.dataset.apartments;
    const facing = this.dataset.flats;

    infoBox.style.display = "block";
    infoBox.style.left = (e.pageX + 15) + "px";
    infoBox.style.top = (e.pageY - 20) + "px";

    infoBox.innerHTML = `
      <div class="tooltip-card">
          <div class="flat-no">${name}</div>
          <div class="flat-info">${apt}</div>
          <div class="flat-facing">${facing}</div>
        </div>
      
    `;
  });

  poly.addEventListener("mouseleave", function() {
    infoBox.style.display = "none";
  });

  // 🔥 CLICK
  poly.addEventListener("click", function () {
    const flat = this.dataset.name;
    window.location.href = `details.php?type=<?php echo $type; ?>&unitName=${flat}`;
  });

});
</script>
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
<script type="text/javascript" src="https://ssbuilders.in/Indraprastha.ar/wp-content/themes/builderstheme/js/krishna1stfloordetails.js?ver=1" id="krishna1stfloordetails.js-js"></script>
</body>
</html>
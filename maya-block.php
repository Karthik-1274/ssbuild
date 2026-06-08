
<?php
$block = $_GET['block'] ?? 'maya';
?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title><?php echo ucfirst($block); ?> Block</title>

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

/* SVG overlay */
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
  stroke:#fff;
  stroke-width:3;
}

/* 🔥 Tooltip */
.info-box{
  position:absolute;
  display:none;
  z-index:1100;
  pointer-events:none;

  background:rgba(61,35,20,.95);
  color:#fff;
  padding:10px 14px;
  border-radius:10px;
  border:2px solid #c7a785;

  max-width:260px;
  font-size:13px;
  box-shadow:0 10px 25px rgba(0,0,0,.4);
}

.info-box h3{
  margin:0 0 6px;
  color:#c7a785;
  font-size:15px;
}

.info-box p{
  margin:2px 0;
  font-size:12px;
}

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

.stat-item {
  margin-bottom: 6px;
}

.stat-number {
  font-weight: bold;
}
</style>
</head>

<body>

<div class="image-container">

  <!-- IMAGE -->
  <img src="mayasabha-img.png">

  <!-- SVG -->
  <!-- <svg class="overlay" viewBox="0 0 1600 900">

    <polygon points="736,691 1233,687 1233,743 493,747 493,698 596,698 721,698 721,691"
      data-name="1st Floor"
      data-apartments="3.5BHK"
      data-size="2220 - 2360 Sft"
      data-flats="5"></polygon>

    <polygon points="628,653 719,651 719,641 1234,636 1233,687"
      data-name="2nd Floor"
      data-apartments="3.5BHK"
      data-size="2280 - 2505 Sft"
      data-flats="5"></polygon>

  </svg> -->
   <svg class="overlay" viewBox="0 0 1600 900" preserveAspectRatio="none">

      <!-- FLOOR 1 -->
      <polygon points="472,612 1138,612 1138,675 472,675"  data-floor="1"  data-name="1st Floor" data-apartments="Clubhouse Area" data-size="Common Space" data-flats="Amenity"></polygon>

      <!-- FLOOR 2 -->
      <polygon points="472,533 1139,533 1139,609 472,609" data-floor="2" data-name="2nd Floor" data-apartments="Clubhouse Area" data-size="Common Space" data-flats="Amenity"></polygon>

      <!-- FLOOR 3 -->
      <polygon points="472,451 1138,451 1138,531 472,531" data-floor="3" data-name="3rd Floor" data-apartments="Clubhouse Area" data-size="Common Space" data-flats="Amenity"></polygon>

      <!-- FLOOR 4 -->
      <polygon points="472,362 1138,362 1138,451 472,451" data-floor="4" data-name="4th Floor" data-apartments="Clubhouse Area" data-size="Common Space" data-flats="Amenity"></polygon>

      <!-- TERRACE / IRREGULAR -->
      <polygon points="
          472,251
          1132,249
          1132,269
          1138,268
          1138,321
          1141,321
          1141,341
          1146,341
          1145,357
          1138,364
          472,361
        " data-name="5th Floor" data-apartments="Open Clubhouse Area"  data-floor="5"  data-size="Common Space" data-flats="Amenity"></polygon>

    </svg>
  <!-- Tooltip -->
  <div class="info-box" id="infoBox"></div>

  <!-- Card -->
  <!-- <div class="project-card">

  <div class="card-header">
  
     
    <button class="toggle-btn">−</button>
  </div>

  <div class="card-content">
    <div class="project-title">Krishna Block</div>

    <div class="project-stats">

      <div class="stat-item">
        <span class="stat-number">50</span>
        <div class="stat-label">Flats</div>
      </div>

      <div class="stat-item">
        <span class="stat-number">3.5BHK</span>
        <div class="stat-label">Apartments</div>
      </div>

      <div class="stat-item">
        <span class="stat-number">2220 - 2505</span>
        <div class="stat-label">Area</div>
      </div>

    </div>

  </div>
</div> -->
<div class="project-card" id="projectCard">

  <div class="card-header" onclick="toggleCard()">
    <h3 class="card-title" id="floorTitle">Current Block</h3>
    <button class="toggle-btn" id="toggleBtn">−</button>
  </div>

  <div class="card-content" id="cardContent">

    <div class="project-title" id="floorName">
    MayaSabha Clubhouse
    </div>

    <div class="project-stats">

      <div class="stat-item">
        <span class="stat-number">Common</span>
        <div class="stat-label">Amenity</div>
      </div>

      <div class="stat-divider"></div>

      <div class="stat-item">
        <span class="stat-number">Clubhouse</span>
        <div class="stat-label">Facility</div>
      </div>

      <div class="stat-divider"></div>

      <div class="stat-item">
        <span class="stat-number">Full</span>
        <div class="stat-label">Floor</div>
      </div>

    </div>

  </div>
</div>
</div>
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

    #menu-item-146{
display: block !important;
    }
</style>
<script>
const infoBox = document.getElementById("infoBox");

document.querySelectorAll("polygon").forEach(poly => {

  // 🔥 HOVER
//   poly.addEventListener("mousemove", function(e) {
//     const name = this.dataset.name;
//     const apt = this.dataset.apartments;
//     const size = this.dataset.size;

//     infoBox.style.display = "block";
//     infoBox.style.left = (e.pageX + 10) + "px";
//     infoBox.style.top = (e.pageY + 10) + "px";

//     infoBox.innerHTML = `
//       <strong>${name}</strong><br>
//       ${apt}<br>
//       ${size}
//     `;
//   });
    poly.addEventListener("mousemove", function(e) {
  const name = this.dataset.name;
  const apt = this.dataset.apartments;
  const size = this.dataset.size;
  const flats = this.dataset.flats;

  infoBox.style.display = "block";
  infoBox.style.left = (e.pageX + 15) + "px";
  infoBox.style.top = (e.pageY - 20) + "px";

  infoBox.innerHTML = `
    <h3>${name}</h3>
    <p>${apt}</p>
    <p>Size: ${size}</p>
    <p>Total Units: ${flats}</p>
    <p style="color:#c7a785;">👉 Click to view floor plan</p>
  `;
});

  poly.addEventListener("mouseleave", function() {
    infoBox.style.display = "none";
  });

  // 🔥 CLICK
//   poly.addEventListener("click", function () {
//     const name = this.dataset.name;

//     if (name.includes("1st")) {
//       window.location.href = "floor-1st.php?block=<?php echo $block; ?>";
//     } else {
//       window.location.href = "floor-typical.php?block=<?php echo $block; ?>";
//     }
//   });
    poly.addEventListener("click", function () {
  const name = this.dataset.name;

  // Extract floor number (1st → 1, 2nd → 2, etc.)
  const floorNumber = name.match(/\d+/)?.[0];
    window.location.href = `maya-floor.php?block=<?php echo $block; ?>&floor=${floorNumber}`;
//   if (name.includes("1st")) {
//     window.location.href = `floor-1st.php?block=<?php echo $block; ?>&floor=${floorNumber}`;
//   } else {
//     window.location.href = `floor-typical.php?block=<?php echo $block; ?>&floor=${floorNumber}`;
//   }
});
});
</script>
<script>
function toggleCard() {
  const content = document.getElementById("cardContent");
  const btn = document.getElementById("toggleBtn");

  content.classList.toggle("collapsed");

  if (content.classList.contains("collapsed")) {
    btn.innerHTML = "+";
  } else {
    btn.innerHTML = "−";
  }
}
</script>
</body>
</html>
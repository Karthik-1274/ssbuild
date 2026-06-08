
<?php
$block = $_GET['block'] ?? 'krishna';
?>
<?php include 'header.php'; ?>
<?php
include 'data/details_map.php';
$allUnits = [];

/*
|--------------------------------------------------------------------------
| FIRST FLOOR
|--------------------------------------------------------------------------
*/

$firstKey = $block . '1st';

if(isset($details_map[$firstKey]))
{
    foreach($details_map[$firstKey]['flats'] as $flatNo => $flat)
    {
        $parts = explode('|', $flat['info']);

        $allUnits[] = [
            'floor'  => 1,
            'flat'   => $flatNo,
            'bhk'    => trim($parts[0] ?? ''),
            'area'   => trim(str_replace('Sft','',$parts[1] ?? '')),
            'facing' => trim(str_replace('Facing','',$parts[2] ?? ''))
        ];
    }
}

/*
|--------------------------------------------------------------------------
| TYPICAL FLOORS (2-10)
|--------------------------------------------------------------------------
*/

$typicalKey = $block . 'typical';

if(isset($details_map[$typicalKey]))
{
    foreach($details_map[$typicalKey]['flats'] as $flatNo => $flat)
    {
        $parts = explode('|', $flat['info']);

        $floor = intval($flatNo / 100);

        $allUnits[] = [
            'floor'  => $floor,
            'flat'   => $flatNo,
            'bhk'    => trim($parts[0] ?? ''),
            'area'   => trim(str_replace('Sft','',$parts[1] ?? '')),
            'facing' => trim(str_replace('Facing','',$parts[2] ?? ''))
        ];
    }
}

//echo count($allUnits);

?>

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
  <img src="Krishna.png">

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
    <svg class="overlay" viewBox="0 0 1600 900" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Krishna overlay">
        <!-- 1ST FLOOR - 17 UNITS -->
        <polygon points="736,691 1233,687 1233,743 493,747 493,698 596,698 721,698 721,691" data-name="1st Floor" data-apartments="3.5BHK" data-size="2220Sqft  -  2360Sqft" data-flats="5" data-image="Krishna1st.png"></polygon>
        <!-- 2ND FLOOR - 17 UNITS -->
        <polygon points="628,653 719,651 719,641 1234,636 1233,687 721,689 719,697 493,697 493,653" data-name="2nd Floor" data-apartments="3.5BHK" data-size="2280Sqft  -  2505Sqft" data-flats="5" data-image="KrishnaAll.png"></polygon>
        <!-- 3RD FLOOR - 17 UNITS -->
        <polygon points="719,610 719,591 1234,588 1234,635 719,641 719,651 493,652 493,610" data-name="3rd Floor" data-apartments="3.5BHK" data-size="2280Sqft  -  2505Sqft" data-flats="5" data-image="KrishnaAll.png"></polygon>
        <!-- 4TH FLOOR - 17 UNITS -->
        <polygon points="719,567 719,544 1234,543 1234,588 721,590 721,610 493,610 493,567" data-name="4th Floor" data-apartments="3.5BHK" data-size="2280Sqft  -  2505Sqft" data-flats="5" data-image="KrishnaAll.png"></polygon>
        <!-- 5TH FLOOR - 17 UNITS -->
        <polygon points="719,519 719,496 1233,492 1234,541 719,544 719,567 493,567 493,523" data-name="5th Floor" data-apartments="3.5BHK" data-size="2280Sqft  -  2505Sqft" data-flats="5" data-image="KrishnaAll.png"></polygon>
        <!-- 6TH FLOOR - 17 UNITS -->
        <polygon points="719,479 719,445 1233,440 1233,491 719,495 719,518 493,522 493,480" data-name="6th Floor" data-apartments="3.5BHK" data-size="2280Sqft  -  2505Sqft" data-flats="5" data-image="KrishnaAll.png"></polygon>
        <!-- 7TH FLOOR - 17 UNITS -->
        <polygon points="719,396 1233,391 1233,438 719,445 719,479 493,479 493,439 719,436" data-name="7th Floor" data-apartments="3.5BHK" data-size="2280Sqft  -  2505Sqft" data-flats="5" data-image="KrishnaAll.png"></polygon>
        <!-- 8TH FLOOR - 17 UNITS -->
        <polygon points="719,347 1233,343 1233,391 719,396 719,436 493,439 493,399 719,395" data-name="8th Floor" data-apartments="3.5BHK" data-size="2280Sqft  -  2505Sqft" data-flats="5" data-image="KrishnaAll.png"></polygon>
        <!-- 9TH FLOOR - 17 UNITS -->
        <polygon points="719,300 1234,291 1233,343 721,348 721,396 493,397 493,356 719,352" data-name="9th Floor" data-apartments="3.5BHK" data-size="2280Sqft  -  2505Sqft" data-flats="5" data-image="KrishnaAll.png"></polygon>
        <!-- 10TH FLOOR - 17 UNITS -->
        <polygon points="719,237 1233,232 1233,291 721,298 719,352 493,356 493,320 595,320 594,292 719,289" data-name="10th Floor" data-apartments="3.5BHK" data-size="2280Sqft  -  2505Sqft" data-flats="5" data-image="KrishnaAll.png"></polygon>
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
       Krishna Block
    </div>

    <div class="project-stats">

      <div class="stat-item">
        <span class="stat-number">5</span>
        <div class="stat-label">Units</div>
      </div>

      <div class="stat-divider"></div>

      <div class="stat-item">
        <span class="stat-number">3.5BHK</span>
        <div class="stat-label">Apartments</div>
      </div>

      <div class="stat-divider"></div>

      <div class="stat-item">
        <span class="stat-number">2220 - 2360</span>
        <div class="stat-label">Sft Range</div>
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

  if (name.includes("1st")) {
    window.location.href = `floor-1st.php?block=<?php echo $block; ?>&floor=${floorNumber}`;
  } else {
    window.location.href = `floor-typical.php?block=<?php echo $block; ?>&floor=${floorNumber}`;
  }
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
<!-- Filter Open Button -->
<!-- <div id="filter-open-btn">
    FILTER
</div> -->
<style>
  #reset-filters{
    background: transparent;
    border: none;

    color: #9a9a9a;

    font-size: 13px;
    letter-spacing: 2px;
    text-transform: uppercase;

    cursor: pointer;

    border-bottom: 1px solid #9a9a9a;
    padding: 0 0 4px 0;

    transition: .3s;
}

#reset-filters:hover{
    color: #fff;
    border-bottom-color: #fff;
}
</style>
<!-- Filter Panel -->
<div id="filter-panel" class ="open">

    <div class="filter-header">

        <h2>Filter Units</h2>
         <button id="reset-filters">
        RESET ALL
        </button>
        <button id="filter-close-btn">
            ✕
        </button>

    </div>

    <div class="filter-body">

        <!-- TYPE -->
        <!-- <div class="filter-group">
            <h4>TYPE</h4>

            <div class="filter-options">
                <button class="filter-btn active">ALL</button>
                <button class="filter-btn">2 BHK</button>
                <button class="filter-btn">3 BHK</button>
                <button class="filter-btn">4 BHK</button>
            </div>
        </div> -->
        <?php
$bhkTypes = array_unique(array_column($allUnits, 'bhk'));
sort($bhkTypes);
?>
        <div class="filter-group">
    <h4>TYPE</h4>
    
    <div class="filter-options">

        <button class="filter-btn active"
                data-filter="bhk"
                data-value="all">
            ALL
        </button>

        <?php foreach($bhkTypes as $bhk): ?>

            <button class="filter-btn"
                    data-filter="bhk"
                    data-value="<?= $bhk; ?>">
                <?= $bhk; ?>
            </button>

        <?php endforeach; ?>

    </div>
</div>
        <!-- ORIENTATION -->
        <!-- <div class="filter-group">
            <h4>ORIENTATION</h4>

            <div class="filter-options">
                <button class="filter-btn active">ALL</button>
                <button class="filter-btn">EAST</button>
                <button class="filter-btn">WEST</button>
                <button class="filter-btn">NORTH</button>
                <button class="filter-btn">SOUTH</button>
            </div>
        </div> -->
          <?php
$facings = array_unique(array_column($allUnits, 'facing'));
sort($facings);
?>
<div class="filter-group">
    <h4>ORIENTATION</h4>

    <div class="filter-options">

        <button class="filter-btn active"
                data-filter="facing"
                data-value="all">
            ALL
        </button>

        <?php foreach($facings as $face): ?>

            <button class="filter-btn"
                    data-filter="facing"
                    data-value="<?= $face; ?>">
                <?= strtoupper($face); ?>
            </button>

        <?php endforeach; ?>

    </div>
</div>
        <!-- AREA -->
        <!-- <div class="filter-group">
            <h4>AREA (SQ.FT)</h4>

            <div class="filter-options">
                <button class="filter-btn active">ALL</button>
                <button class="filter-btn">1785</button>
                <button class="filter-btn">2220</button>
                <button class="filter-btn">2360</button>
            </div>
        </div> -->
          <?php
$areas = array_unique(array_column($allUnits, 'area'));
sort($areas);
?>

<div class="filter-group">
    <h4>AREA (SQ.FT)</h4>

    <div class="filter-options">

        <button class="filter-btn active"
                data-filter="area"
                data-value="all">
            ALL
        </button>

        <?php foreach($areas as $area): ?>

            <button class="filter-btn"
                    data-filter="area"
                    data-value="<?= $area; ?>">
                <?= $area; ?>
            </button>

        <?php endforeach; ?>

    </div>
</div>
        <!-- FLOOR -->
        <!-- <div class="filter-group">
            <h4>FLOOR</h4>

            <div class="filter-options floor-grid">

                <button class="filter-btn active">ALL</button>

                <button class="filter-btn">1</button>
                <button class="filter-btn">2</button>
                <button class="filter-btn">3</button>
                <button class="filter-btn">4</button>
                <button class="filter-btn">5</button>

            </div>
        </div> -->
        <?php
$floors = array_unique(array_column($allUnits, 'floor'));
sort($floors);
?>

<div class="filter-group">
    <h4>FLOOR</h4>

    <div class="filter-options">

        <button class="filter-btn active"
                data-filter="floor"
                data-value="all">
            ALL
        </button>

        <?php foreach($floors as $floor): ?>

            <button class="filter-btn"
                    data-filter="floor"
                    data-value="<?= $floor; ?>">
                <?= $floor; ?>
            </button>

        <?php endforeach; ?>

    </div>
</div>
  <!-- SUMMARY BOX -->

<div id="availability-summary">

    <div id="total-units">
        <?= count($allUnits) ?>
    </div>

    <div class="available-label">
        AVAILABLE UNITS
    </div>

        <?php
$bhkCounts = [];

foreach($allUnits as $unit)
{
    $bhk = $unit['bhk'];

    if(!isset($bhkCounts[$bhk]))
        $bhkCounts[$bhk] = 0;

    $bhkCounts[$bhk]++;
}
?>

<div class="bhk-summary">

    <?php foreach($bhkCounts as $bhk => $count): ?>

        <div>
            <span class="bhk-count"
                  data-bhk="<?= htmlspecialchars($bhk) ?>">
                <?= $count ?>
            </span>

            <small><?= htmlspecialchars($bhk) ?></small>
        </div>

    <?php endforeach; ?>

</div>

</div>

<!-- SELECT UNIT -->

<div class="select-unit-title">
    SELECT UNIT
</div>

<div id="unit-results"></div>

    </div>

</div>

<!-- Overlay -->
<div id="filter-overlay"></div>
<style>
  /* SUMMARY BOX */

#availability-summary{
    border:1px solid rgba(255,255,255,.15);
    padding:35px 20px;
    margin:30px 0;
    text-align:center;
}

#total-units{
    font-size:72px;
    line-height:1;
    color:#fff;
    font-family:serif;
    margin-bottom:15px;
}

.available-label{
    color:#7d7d7d;
    letter-spacing:4px;
    font-size:14px;
    margin-bottom:25px;
}

.bhk-summary{
    display:flex;
    justify-content:center;
    gap:50px;
}

.bhk-summary div{
    text-align:center;
}

.bhk-summary span{
    display:block;
    font-size:36px;
    color:#fff;
    margin-bottom:5px;
}

.bhk-summary small{
    color:#8d8d8d;
    font-size:12px;
    letter-spacing:1px;
}

/* SELECT UNIT */

.select-unit-title{
    margin-top:25px;
    margin-bottom:15px;

    color:#8d8d8d;
    font-size:13px;
    letter-spacing:4px;

    border-bottom:1px solid rgba(255,255,255,.15);
    padding-bottom:10px;
}

/* RESULTS */

#unit-results{
    display:flex;
    flex-direction:column;
    gap:10px;
}

.unit-card{
    border:1px solid rgba(255,255,255,.15);
    padding:18px;
    cursor:pointer;
    transition:.3s;
}

.unit-card:hover{
    border-color:#b58d5a;
}

.unit-title{
    color:#fff;
    font-size:20px;
    margin-bottom:5px;
}

.unit-facing,
.unit-flat{
    color:#9d9d9d;
    font-size:14px;
}
</style>
<style>
  .filter-btn.active{
    background:#4a4a4a;
    color:#fff;
    border:1px solid #666;
}
  /* OPEN BUTTON */

#filter-open-btn{
    position: fixed;
    left: 20px;
    top: 50%;
    transform: translateY(-50%);
    z-index: 9998;

    padding: 12px 20px;

    background: #2d170d;
    color: #fff;

    cursor: pointer;

    font-size: 14px;
    letter-spacing: 2px;
}


/* PANEL */

#filter-panel{

    position: fixed;

    top: 0;
    left: -420px;

    width: 420px;
    height: 100vh;

    background: #080808;

    z-index: 10000;

    transition: .4s ease;

    overflow-y: auto;

    color: white;
}

#filter-panel.open{
    left: 0;
}

/* HEADER */

.filter-header{

    display: flex;
    justify-content: space-between;
    align-items: center;

    padding: 25px;

    border-bottom: 1px solid #333;
}

.filter-header h2{
    margin: 0;
    font-size: 30px;
    font-weight: 300;
}

#filter-close-btn{

    width: 45px;
    height: 45px;

    background: transparent;

    border: 1px solid #555;

    color: white;

    cursor: pointer;

    font-size: 22px;
}

/* BODY */

.filter-body{
    padding: 25px;
}

.filter-group{
    margin-bottom: 35px;
}

.filter-group h4{

    color: #999;

    font-size: 13px;

    letter-spacing: 4px;

    margin-bottom: 15px;

    border-bottom: 1px solid #333;

    padding-bottom: 10px;
}

.filter-options{

    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.filter-btn{

    min-width: 90px;

    padding: 12px 18px;

    background: transparent;

    border: 1px solid #444;

    color: #ccc;

    cursor: pointer;

    transition: .3s;
}

.filter-btn:hover{
    border-color: #c6a26a;
}

.filter-btn.active{

    background: #444;

    color: white;
}

/* FLOOR GRID */

.floor-grid{
    display: grid;
    grid-template-columns: repeat(4,1fr);
    gap: 8px;
}

/* OVERLAY */

#filter-overlay{

    position: fixed;

    inset: 0;

    background: rgba(0,0,0,.5);

    opacity: 0;
    visibility: hidden;

    transition: .3s;

    z-index: 9999;
}

#filter-overlay.show{

    opacity: 1;
    visibility: visible;
}

</style>
<script>

const filterPanel =
document.getElementById("filter-panel");

const overlay =
document.getElementById("filter-overlay");

// document
// .getElementById("filter-open-btn")
// .addEventListener("click", function(){

//     filterPanel.classList.add("open");
//     overlay.classList.add("show");

// });

document
.getElementById("filter-close-btn")
.addEventListener("click", closeFilter);

overlay.addEventListener("click", closeFilter);

function closeFilter(){

    filterPanel.classList.remove("open");
    overlay.classList.remove("show");
}

</script>
<script>

const filters = {
    bhk:'all',
    facing:'all',
    area:'all',
    floor:'all'
};

document.querySelectorAll('.filter-btn')
.forEach(btn => {

    btn.addEventListener('click', function(){

        const type = this.dataset.filter;
        const value = this.dataset.value;

        // Remove active from same group
        document
            .querySelectorAll(`.filter-btn[data-filter="${type}"]`)
            .forEach(b => b.classList.remove('active'));

        // Activate clicked button
        this.classList.add('active');

        filters[type] = value;

        applyFilters();
    });

});

const allUnits = <?= json_encode($allUnits); ?>;


function applyFilters(){

    console.log("allUnits length =", allUnits.length);

    let filtered = allUnits.filter(unit => {

        if(filters.bhk !== 'all' &&
           unit.bhk !== filters.bhk)
            return false;

        if(filters.facing !== 'all' &&
           unit.facing !== filters.facing)
            return false;

        if(filters.area !== 'all' &&
           unit.area !== filters.area)
            return false;

        if(filters.floor !== 'all' &&
           unit.floor != filters.floor)
            return false;

        return true;
    });
          // Total count
    document.getElementById('total-units').innerText =
        filtered.length;

    // Dynamic BHK counts
    const bhkCounts = {};

    filtered.forEach(unit => {

        if(!bhkCounts[unit.bhk])
            bhkCounts[unit.bhk] = 0;

        bhkCounts[unit.bhk]++;

    });
     document.querySelectorAll('.bhk-count')
    .forEach(el => {

        const bhk = el.dataset.bhk;

        el.innerText = bhkCounts[bhk] || 0;

    });
    // console.log("filtered length =", filtered.length);

    // document.getElementById('total-units').innerText =
    //     filtered.length;
}

</script>
<script>
  document.getElementById('reset-filters')
.addEventListener('click', function(){

    // Reset filter values
    filters.bhk = 'all';
    filters.facing = 'all';
    filters.area = 'all';
    filters.floor = 'all';

    // Remove active from ALL buttons
    document
        .querySelectorAll('.filter-btn')
        .forEach(btn => btn.classList.remove('active'));

    // Activate only ALL buttons
    document
        .querySelectorAll('.filter-btn[data-value="all"]')
        .forEach(btn => btn.classList.add('active'));

    // Recalculate counts
    applyFilters();

});
</script>
</body>
</html>
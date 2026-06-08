<?php
$block = $_GET['block'] ?? 'maya';
$floor = $_GET['floor'] ?? 1;
$uname = $_GET['uname'] ?? ($floor . "th Floor");

$maya_room_map = [

    1 => [

        'reception' => [
            'polygon'  => '420,220 720,220 720,420 420,420',
            'panorama' => '360/maya/1/reception.jpg'
        ],

        'grocery' => [
            'polygon'  => '820,220 1180,220 1180,520 820,520',
            'panorama' => '360/maya/1/grocery.jpg'
        ],

        'clinic' => [
            'polygon'  => '300,520 520,520 520,700 300,700',
            'panorama' => '360/maya/1/clinic.jpg'
        ]

    ],

    2 => [

        'banquet' => [
            'polygon'  => '420,220 980,220 980,620 420,620',
            'panorama' => '360/maya/2/banquet.jpg'
        ],

        'dining' => [
            'polygon'  => '980,220 1320,220 1320,620 980,620',
            'panorama' => '360/maya/2/dining.jpg'
        ]

    ]

];
$rooms = $maya_room_map[$floor] ?? [];
/* 🔥 LOCAL IMAGE MAP (ONLY MAYA) */
$image_map = [

  
  'maya' => [
    1 => 'https://ssbuilders.in/Indraprastha.ar/wp-content/uploads/2025/12/First_Floor.png',
    2 => 'https://ssbuilders.in/Indraprastha.ar/wp-content/uploads/2025/12/second_Floor.png',
    3 => 'https://ssbuilders.in/Indraprastha.ar/wp-content/uploads/2025/12/Third_Floor.png',
    4 => 'https://ssbuilders.in/Indraprastha.ar/wp-content/uploads/2025/12/Fourth_Floor.png',
    5 => 'https://ssbuilders.in/Indraprastha.ar/wp-content/uploads/2025/12/Fifth_Floor.png'
  ]
];

/* 🔥 LOCAL DETAILS MAP (ONLY MAYA) */
$details_map = 
[
  
  "maya"=> [
  "title"=> "Maya Block | ",
  "flats"=> [
   "1"=> [
      "info"=> "",
      "specs"=> [
       "<label>CENTRAL COURT YARD (OPEN TO SKY)</label>  36'0\"X14'0\"",
  "<label>RECEPTION & WAITING</label>  27'3\"X28'3\"",
  "<label>LIFT & STAIRCASE LOBBY</label>  12'0\"X28'0\"",
  "<label>GROCERY STORE</label>  39'4½\"X36'3\"",
  "<label>CLINIC-1</label>  8'0\"X8'0\"",
  "<label>CLINIC-2</label>  8'0\"X13'6\"",
  "<label>PHARMACY</label>  11'0\"X12'0\"",
  "<label>CRECHE / SR. CITIZEN LOUNGE</label>  43'0\"X23'0\"",
  "<label>CONFERENCE</label>  18'0\"X11'0\"",
  "<label>OFFICE</label>  18'0\"X11'9\"",
  "<label>CABIN</label>  9'0\"X8'0\"",
  "<label>WORK STATION</label>  9'0\"X14'9\"",
  "<label>OUTDOOR DECK</label>  13'0\"X11'9\"",
  "<label>STORAGE SPACE</label>  16'3\"X10'0\"",
  "<label>SHE</label>  10'0\"X12'6\"",
  "<label>HE</label>  15'6\"X8'3\"",
  "<label>FIRE ESCAPE CORE</label>  11'0\"X29'3\"",
  "<label>LIFT</label>  8'3\"X6'3\"",
  "<label>LIFT</label>  6'6\"X6'6\"",
  "<label>LIFT</label>  6'6\"X6'6\"",
  "<label>FLOOR MAINTENANCE</label>  6'6\"X6'0\""
      ]
    ],
    "2"=> [
      "info"=> "",
      "specs"=> [
       "<label>CENTRAL COURT YARD (OPEN TO SKY)</label>  36'0\"X14'0\"",
  "<label>BANQUET HALL (PAX. 175-200)</label>  11'0\"X29'3\"",
  "<label>LOUNGE AREA</label>  19'9\"X28'0\"",
  "<label>LIFT & STAIRCASE LOBBY</label>  12'0\"X28'0\"",
  "<label>DINING (PAX. 75-100)</label>  47'9\"X23'0\"",
  "<label>KITCHEN</label>  15'6\"X17'6\"",
  "<label>UTILITY</label>  15'6\"X7'6\"",
  "<label>OUTDOOR DINING</label>  20'0\"X16'9\"",
  "<label>GREEN RM</label>  6'10½\"X13'0\"",
  "<label>HAND WASH ZONE</label>  15'6\"X14'9\"",
  "<label>SHE</label>  10'0\"X12'6\"",
  "<label>HE</label>  15'6\"X8'3\"",
  "<label>FIRE ESCAPE CORE</label>  11'0\"X29'3\"",
  "<label>LIFT</label>  8'3\"X6'3\"",
  "<label>LIFT</label>  6'6\"X6'6\"",
  "<label>LIFT</label>  6'6\"X6'6\""

      ]
    ],
    "3"=> [
      "info"=> "",
      "specs"=> [
        "<label>CENTRAL COURT YARD (OPEN TO SKY)</label>  36'0\"X14'0\"",
  "<label>OPEN CAFETERIA (PAX. 65-85)</label>  19'0\"X51'9\"",
  "<label>LIFT & STAIRCASE LOBBY</label>  12'0\"X28'0\"",
  "<label>ALFRESCO</label>  10'3\"X32'6\"",
  "<label>KITCHEN</label>  7'10½\"X11'0\"",
  "<label>LIBRARY/CONFERENCE</label>  43'0\"X23'0\"",
  "<label>OUTDOOR LIBRARY</label>  13'0\"X23'9\"",
  "<label>ENTRANCE LOBBY</label>  19'3\"X13'0\"",
  "<label>MALE SPA/SALON</label>  27'7½\"X36'3\"",
  "<label>FEMALE SPA/SALON</label>  27'7½\"X36'3\"",
  "<label>UTILITY</label>  9'3\"X8'0\"",
  "<label>UTILITY</label>  9'3\"X8'0\"",
  "<label>SHE</label>  10'0\"X12'6\"",
  "<label>HE</label>  15'6\"X8'3\"",
  "<label>FIRE ESCAPE CORE</label>  11'0\"X29'3\"",
  "<label>LIFT</label>  8'3\"X6'3\"",
  "<label>LIFT</label>  6'6\"X6'6\"",
  "<label>LIFT</label>  6'6\"X6'6\""
      ]
    ],
    "4"=> [
      "info"=> "",
      "specs"=> [
      "<label>CENTRAL COURT YARD (OPEN TO SKY)</label>  36'0\"X14'0\"",
  "<label>LIFT & STAIRCASE LOBBY</label>  12'0\"X28'0\"",
  "<label>YOGA / AEROBICS</label>  27'3\"X14'0\"",
  "<label>CIRCULATION SPACE</label>  19'0\"X13'3\"",
  "<label>SQUASH COURT</label>  31'3\"X23'0\"",
  "<label>INDOOR GAMES GALLERY</label>  39'3\"X23'0\"",
  "<label>OUTDOOR DECK</label>  13'0\"X23'9\"",
  "<label>MALE GYM</label>  27'7½\"X30'3\"",
  "<label>OUTDOOR GYM DECK</label>  28'4½\"X8'0\"",
  "<label>FEMALE GYM</label>  27'7½\"X30'3\"",
  "<label>OUTDOOR GYM DECK</label>  28'4½\"X8'0\"",
  "<label>SHE</label>  10'0\"X12'6\"",
  "<label>HE</label>  15'6\"X8'3\"",
  "<label>FIRE ESCAPE CORE</label>  11'0\"X29'3\"",
  "<label>LIFT</label>  8'3\"X6'3\"",
  "<label>LIFT</label>  6'6\"X6'6\"",
  "<label>LIFT</label>  6'6\"X6'6\"",
  "<label>FLOOR MAINTENANCE</label>  6'6\"X6'0\""
      ]
    ],
    "5"=> [
      "info"=> "",
      "specs"=> [
        "<label>CENTRAL COURT YARD (OPEN TO SKY)</label>  36'0\"X14'0\"",
  "<label>LIFT & STAIRCASE LOBBY</label>  12'0\"X28'0\"",
  "<label>CIRCULATION SPACE</label>  19'0\"X13'3\"",
  "<label>ART GALLERY</label>  19'0\"X14'0\"",
  "<label>OUTDOOR ART GALLERY</label>  10'3\"X15'6\"",
  "<label>SQUASH COURT (BELOW)</label>  31'3\"X23'0\"",
  "<label>PARTY/BAR LOUNGE (PAX. 60-75)</label>  39'3\"X23'0\"",
  "<label>BAR DECK</label>  20'9\"X16'9\"",
  "<label>OPEN EXHIBITION GALLERY</label>  36'0\"X18'7½\"",
  "<label>PANTRY</label>  5'0\"X6'7½\"",
  "<label>ROOM-1</label>  14'3\"X12'3\"",
  "<label>ROOM-2</label>  13'0\"X15'0\"",
  "<label>ROOM-3</label>  12'4½\"X13'7½\"",
  "<label>ROOM-4</label>  13'0\"X15'0\"",
  "<label>SHE</label>  10'0\"X12'6\"",
  "<label>HE</label>  15'6\"X8'3\"",
  "<label>FIRE ESCAPE CORE</label>  11'0\"X29'3\"",
  "<label>LIFT</label>  8'3\"X6'3\"",
  "<label>LIFT</label>  6'6\"X6'6\"",
  "<label>LIFT</label>  6'6\"X6'6\"",
  "<label>FLOOR MAINTENANCE</label>  6'6\"X6'0\""
      ]
    ]
  ]
]
];
  // ✅ Pick correct block

/* 🔥 GET DATA */
$image = $image_map[$block][$floor] ?? 'images/default.png';
$details = $details_map[$block]['flats'][$floor] ?? null;

/* 🔥 TITLE */
function getSuffix($n) {
  if ($n % 10 == 1 && $n % 100 != 11) return "st";
  if ($n % 10 == 2 && $n % 100 != 12) return "nd";
  if ($n % 10 == 3 && $n % 100 != 13) return "rd";
  return "th";
}

$title = "Maya Block | " . $floor . getSuffix($floor) . " Floor";
?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title><?= $title ?></title>

<style>
body { margin:0; background:#f0e1d1; }

.image-container {
  width:100%;
  height:100vh;
}

.image-container img {
  width:100%;
  height:100%;
  object-fit:contain;
}

/* card same as yours */
.project-card {
  position:fixed;
  bottom:20px;
  right:20px;
  width:300px;
max-height:80vh ;
  background:#1a0f08;
  color:#fff;
  border-radius:20px;
  border:2px solid #c7a785;
  padding:15px;
}
</style>
</head>

<body>


<!-- <div class="image-container">
  <img class="image-fluid" src="<?php echo $image; ?>" alt="Block Floor Plan">
</div> -->
<div class="image-container">

    <div class="maya-wrapper">

        <img class="image-fluid"
             src="<?php echo $image; ?>">

        <?php if(!empty($rooms)): ?>

            <svg class="room-svg"
                 viewBox="0 0 1600 900"
                 preserveAspectRatio="none">

                <?php foreach($rooms as $room => $data): ?>

                    <polygon

                        class="room-polygon"

                        points="<?php echo $data['polygon']; ?>"

                        data-room="<?php echo ucfirst($room); ?>"

                        data-url="360-view.php?panorama=<?php echo urlencode($data['panorama']); ?>"

                    />

                <?php endforeach; ?>

            </svg>

        <?php endif; ?>

        <div class="room-tooltip"
             id="roomTooltip"></div>

    </div>

</div>
<!-- <div class="project-card">
  <h3><?= $title ?></h3>

  <p><?= $details['info'] ?? '' ?></p>

  <h4>Specifications</h4>

  <?php if($details): ?>
    <div class="spec-list">
  <?php foreach($details['specs'] as $spec): ?>
    <div class="spec-row"><?= $spec ?></div>
  <?php endforeach; ?>
</div>
  <?php endif; ?>
</div> -->
<div class="project-card" id="projectCard">

  <div class="card-header" onclick="toggleCard()">
    <h3 class="card-title"><?= $title ?></h3>
    <button class="toggle-btn" id="toggleBtn">−</button>
  </div>

  <div class="card-content" id="cardContent">

    <div class="project-tagline">Specifications</div>

    <?php if($details): ?>
      <div class="spec-list">
        <?php foreach($details['specs'] as $spec): ?>
          <div class="spec-row"><?= $spec ?></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

  </div>
</div>

<style>
    .card-header {
  background: linear-gradient(135deg, #c7a785, #b8956f);
  color: #2c1810;
  padding: 6px 12px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  cursor: pointer;
  border-radius: .5rem;
}

.card-title {
  font-size: 16px;
  margin: 0;
}

.toggle-btn {
  background: none;
  border: none;
  font-size: 18px;
  cursor: pointer;
}

.card-content {
  padding: 12px;
  overflow-y: auto;
  max-height: 70vh;
}

.card-content.collapsed {
  display: none;
}
    .spec-list {
  margin-top: 12px;
}

.spec-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 3px 0;
  font-size: 13px;
  /* border-bottom: 1px solid rgba(199,167,133,0.2); */
}

.spec-row label {
  color: #c7a785;
  
  margin-right: 10px;
  min-width: 65%;
}

.spec-row span {
  color: #fff;
}
</style>
<style>
  .maya-wrapper{
    position:relative;
    width:100%;
    height:100%;
}

.room-svg{
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:100%;

}

.room-polygon{
    fill:rgba(255,255,255,.03);
    stroke:#fff;
    stroke-width:2;
    cursor:pointer;
    transition:.3s;
}

.room-polygon:hover{
    fill:rgba(255,215,0,.35);
    stroke:gold;
}

.room-tooltip{
    position:absolute;
    display:none;
    background:#2c1810;
    color:#fff;
    padding:8px 12px;
    border-radius:10px;
    z-index:9999;
    pointer-events:none;
    border:1px solid #c7a785;
}
</style>

<script>

const tooltip =
document.getElementById("roomTooltip");

document
.querySelectorAll(".room-polygon")
.forEach(room => {

    room.addEventListener(
        "mousemove",
        function(e){

            tooltip.style.display =
            "block";

            tooltip.innerHTML =
                this.dataset.room +
                "<br><small>Click to view 360°</small>";

            tooltip.style.left =
                (e.pageX + 15) + "px";

            tooltip.style.top =
                (e.pageY - 20) + "px";
        }
    );

    room.addEventListener(
        "mouseleave",
        function(){

            tooltip.style.display =
            "none";
        }
    );

    room.addEventListener(
        "click",
        function(){

            window.location.href =
            this.dataset.url;
        }
    );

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
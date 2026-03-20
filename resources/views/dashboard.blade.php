<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Smart Trash Bin · Portfolio</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: #1e1e2f;
      color: #ffffff;
      font-family: 'Arial', sans-serif;
    }

    .accent {
      color: #0ff;
    }

    .hero {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      background: #2a2a3d;
      border-radius: 15px;
      padding: 30px;
      margin-bottom: 40px;
    }

    .hero-text {
      max-width: 600px;
    }

    .hero-text h2 {
      font-size: 2rem;
      margin-bottom: 15px;
    }

    .hero-text p {
      font-size: 0.95rem;
      line-height: 1.6;
    }

    .hero-img {
      width: 300px;
      height: 300px;
      border-radius: 20px;
      object-fit: cover;
      border: 3px solid #0ff;
    }

    .dropdown-menu a {
      cursor: pointer;
    }

    h3,
    h4 {
      margin-top: 30px;
      margin-bottom: 15px;
      color: #0ff;
    }

    img.img-fluid {
      border-radius: 15px;
    }

    /* modal image sizing */
    .modal-content img {
      max-height: 300px;
      width: auto;
      margin-left: auto;
      margin-right: auto;
      border-radius: 12px;
    }

    .modal-content {
      background-color: #2a2a3d;
      border-radius: 15px;
      color: white;
    }

    .btn-close-white {
      filter: invert(1) grayscale(100%) brightness(200%);
    }

    /* feature cards */
    .feature-card {
      background: #2e2e45;
      border-radius: 20px;
      padding: 1.5rem 1rem;
      text-align: center;
      height: 100%;
      border-bottom: 3px solid #0ff;
    }

    .feature-icon {
      font-size: 2.5rem;
      margin-bottom: 0.75rem;
      display: inline-block;
    }

    .feature-card p {
      margin-bottom: 0;
      font-size: 0.95rem;
    }
  </style>
</head>

<body>

  <div class="container py-5">

    <!-- ========== HERO SECTION ========== -->
    <div class="hero">

      <div class="hero-text">
        <h2>
          Smart Trash Bin
          <span class="accent">Monitoring System Portfolio</span>
        </h2>

        <p>
          The Smart Trash Bin for Bottle‑Only Waste with Bottle Counting and Real‑Time Web Monitoring
          is an IoT‑based waste management system designed to automate bottle disposal and improve monitoring efficiency.
        </p>

        <p>
          <strong>Goal:</strong> Automatically monitor, manage, and display the trash bin status in real time using IoT technology.
          Reduce manual waste checking and improve waste management efficiency.
        </p>

        <!-- Buttons row -->
        <div class="d-flex flex-wrap gap-3 mt-4">

          <!-- COMPONENTS dropdown -->
          <div class="dropdown">
            <button class="btn btn-primary dropdown-toggle" type="button" id="componentsDropdown"
              data-bs-toggle="dropdown">
              🔧 Select a component
            </button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalEsp32">ESP32</a></li>
              <li><a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalServo">Servo motor</a></li>
              <li><a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalJumper">Jumper wires</a></li>
              <li><a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalUltra">Ultrasonic sensor</a></li>
              <li><a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalBreadboard">Breadboard</a></li>
              <li><a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalIR">IR sensor</a></li>
              <li><a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalBuzzer">Buzzer</a></li>
            </ul>
          </div>

          <!-- PROPONENT dropdown (team members) -->
          <div class="dropdown">
            <button class="btn btn-outline-info dropdown-toggle" type="button" id="proponentDropdown"
              data-bs-toggle="dropdown">
              👥 PROPONENT
            </button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalJunveil">Junveil Donaire</a></li>
              <li><a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalChamel">Chamel Evangelista</a></li>
              <li><a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalGhinserge">Ghinserge Garcia</a></li>
              <li><a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalJerome">Jerome Augis</a></li>
            </ul>
          </div>
        </div>
      </div>

      <!-- hero image -->
     <!-- hero image -->
<div>
  <img src="/images/smartlogo.jpg"
       class="hero-img"
       alt="Smart Trash Bin Logo">
</div>
    </div>
    <!-- ========== END HERO ========== -->


    <!-- ========== FEATURE SECTION (based on provided list) ========== -->
    <div class="mt-5">
      <h3 class="mb-4">✨ Key features</h3>
      <div class="row g-4">
        <!-- feature 1 -->
        <div class="col-md-4 col-sm-6">
          <div class="feature-card">
            <span class="feature-icon">🗑️📡</span>
            <h5>Real‑Time Trash Monitoring</h5>
            <p>Monitors bin status (Not full, full) using sensors and sends data to the database.</p>
          </div>
        </div>
        <!-- feature 2 -->
        <div class="col-md-4 col-sm-6">
          <div class="feature-card">
            <span class="feature-icon">🍾🔍</span>
            <h5>Bottle Detection System</h5>
            <p>Sensors detect when a bottle is inserted and record the event.</p>
          </div>
        </div>
    
        <!-- feature 4 -->
        <div class="col-md-4 col-sm-6">
          <div class="feature-card">
            <span class="feature-icon">🧾📊</span>
            <h5>User Disposal History</h5>
            <p>Records the number of bottles disposed by the user.</p>
          </div>
        </div>
        <!-- feature 5 -->
        <div class="col-md-4 col-sm-6">
          <div class="feature-card">
            <span class="feature-icon">👤⚙️</span>
            <h5>Profile Management</h5>
            <p>Admin information</p>
          </div>
        </div>
      </div>
    </div>


    <!-- ========== CIRCUIT DIAGRAM ========== -->
    <div class="mt-5 text-center">
      <h3>🔌 Circuit diagram</h3>
      <!-- placeholder for Circuit.png – you can replace the src with your actual image -->
        <img src="/images/Circuit.png"
         class="img-fluid mt-3"
         style="max-width: 800px;"
         alt="Circuit Diagram">
      <p class="text-muted mt-2"><i>(replace with /images/Circuit.png)</i></p>
    </div>

    <!-- ========== ADDITIONAL SYSTEM FLOW (optional but nice) ========== -->
    <div class="mt-5">
      <h4>📋 How it works</h4>
      <div class="row">
        <div class="col-md-8">
          <p class="lead">Ultrasonic & IR sensors detect waste level and bottle insertion → ESP32 sends data via WiFi → Real‑time dashboard updates. Admin can log in, view disposal history, and admin profile.</p>
        </div>
       
      </div>
    </div>
  </div>
  <!-- end container -->


  <!-- ========== MODALS : COMPONENTS (hardware) ========== -->
  <!-- ESP32 -->
  <div class="modal fade" id="modalEsp32" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content text-center p-3">
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        <img src="/images/Esp32.jpg"
         class="img-fluid mt-3"
         style="max-width: 800px;"
         alt="Esp32">
        <p><strong>ESP32</strong> – Main controller that connects the smart trash bin to WiFi and sends data.</p>
      </div>
    </div>
  </div>
  <!-- Servo -->
  <div class="modal fade" id="modalServo" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content text-center p-3">
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        <img src="/images/ServoMotor.jpg"
         class="img-fluid mt-3"
         style="max-width: 800px;"
         alt="ServoMotor">
        <p><strong>Servo motor</strong> – Controls the opening and closing mechanism of the smart trash bin lid.</p>
      </div>
    </div>
  </div>
  <!-- Jumper wires -->
  <div class="modal fade" id="modalJumper" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content text-center p-3">
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        <img src="/images/Jumper wires.jpg"
         class="img-fluid mt-3"
         style="max-width: 800px;"
         alt="Jumper wires">
        <p><strong>Jumper wires</strong> – Used for connecting different components on the breadboard and the ESP32.</p>
      </div>
    </div>
  </div>
  <!-- Ultrasonic -->
  <div class="modal fade" id="modalUltra" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content text-center p-3">
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
       <img src="/images/ultrasonic sensor.jpg"
         class="img-fluid mt-3"
         style="max-width: 800px;"
         alt="ultrasonic sensor">
        <p><strong>Ultrasonic sensor</strong> – Measures the distance to the trash surface to detect fill level.</p>
      </div>
    </div>
  </div>
  <!-- Breadboard -->
  <div class="modal fade" id="modalBreadboard" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content text-center p-3">
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
         <img src="/images/Breadboard.jpg"
         class="img-fluid mt-3"
         style="max-width: 800px;"
         alt="Breadboard">
        <p><strong>Breadboard</strong> – Used to prototype the circuit and connect all components without soldering.</p>
      </div>
    </div>
  </div>
  <!-- IR sensor -->
  <div class="modal fade" id="modalIR" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content text-center p-3">
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        <img src="/images/Ir sensor.jpg"
         class="img-fluid mt-3"
         style="max-width: 800px;"
         alt="Ir sensor">
        <p><strong>IR sensor</strong> – Detects motion or bottle presence for automated operation.</p>
      </div>
    </div>
  </div>
  <!-- Buzzer -->
  <div class="modal fade" id="modalBuzzer" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content text-center p-3">
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        <img src="/images/buzzer.jpg"
         class="img-fluid mt-3"
         style="max-width: 800px;"
         alt="buzzer">
        <p><strong>Buzzer</strong> – Provides audio feedback when a bottle is detected or the bin is full.</p>
      </div>
    </div>
  </div>

  <!-- ========== MODALS : TEAM MEMBERS ========== -->
  <div class="modal fade" id="modalJunveil" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content text-center p-3">
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        <img src="/images/junveil.jpg"
         class="img-fluid mt-3"
         style="max-width: 800px;"
         alt="junveil">
        <p><strong>Junveil Donaire</strong> – Team member / proponent</p>
      </div>
    </div>
  </div>
  <div class="modal fade" id="modalChamel" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content text-center p-3">
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
         <img src="/images/chamel.jpg"
         class="img-fluid mt-3"
         style="max-width: 800px;"
         alt="chamel">
        <p><strong>Chamel Evangelista</strong> – Team member / proponent</p>
      </div>
    </div>
  </div>
<!-- Ghinserge Garcia Modal -->
<div class="modal fade" id="modalGhinserge" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content text-center p-3">
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>

      <img src="/images/ghin.jpg"
           class="img-fluid mt-3"
           style="max-width: 800px;"
           alt="Ghinserge Garcia">

      <p><strong>Ghinserge Garcia</strong> – Team member / proponent</p>
    </div>
  </div>
</div>
  <div class="modal fade" id="modalJerome" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content text-center p-3">
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        <img src="/images/Jerome.jpg"
         class="img-fluid mt-3"
         style="max-width: 800px;"
         alt="Jerome">
        <p><strong>Jerome Augis</strong> – Team member / proponent</p>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <!-- optional: close modal on backdrop click etc already included -->

</body>

</html>
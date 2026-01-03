<head>
    <meta charset="UTF-8">
    <title>Healthcare Dashboard</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <style>
        body {
            background: #f6f7fb;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 1300px;
            margin: auto;
        }

        .stats-grid,
        .middle-grid,
        .bottom-grid {
            display: grid;
            gap: 20px;
        }

        .stats-grid { grid-template-columns: repeat(4, 1fr); }
        .middle-grid { grid-template-columns: 2fr 1fr; }
        .bottom-grid { grid-template-columns: 2fr 1fr 1fr; }

        .card {
            background: #fff;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,.05);
        }

        .stat {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 20px;
        }

        .purple { background: #7b3ff2; }
        .blue { background: #4da3ff; }
        .orange { background: #ff8c5a; }
        .pink { background: #ff5a87; }

        .list {
            list-style: none;
            padding: 0;
        }

        .list li {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
        }

        .highlight {
            background: linear-gradient(135deg, #7b3ff2, #5a1fdc);
            color: white;
            text-align: center;
        }

    </style>
</head>

<div class="container">

    <!-- TOP STATS -->
    <div class="stats-grid">
        <div class="card stat">
            <div class="icon purple"><i class="fa-solid fa-bed"></i></div>
            <div>
                <h2>3,256</h2>
                <p>Total Patients</p>
            </div>
        </div>

        <div class="card stat">
            <div class="icon blue"><i class="fa-solid fa-user-nurse"></i></div>
            <div>
                <h2>394</h2>
                <p>Available Staff</p>
            </div>
        </div>

        <div class="card stat">
            <div class="icon orange"><i class="fa-solid fa-wallet"></i></div>
            <div>
                <h2>$2,536</h2>
                <p>Avg Treat. Costs</p>
            </div>
        </div>

        <div class="card stat">
            <div class="icon pink"><i class="fa-solid fa-ambulance"></i></div>
            <div>
                <h2>38</h2>
                <p>Available Cars</p>
            </div>
        </div>
    </div>

    <!-- MIDDLE -->
    <div class="middle-grid">

        <div class="card large">
            <h3>Outpatients vs. Inpatients Trend</h3>
            <canvas id="barChart"></canvas>
        </div>

        <div class="card">
            <h3>Patients by Gender</h3>
            <canvas id="genderChart"></canvas>
        </div>

    </div>

    <!-- BOTTOM -->
    <div class="bottom-grid">

        <div class="card">
            <h3>Time Admitted</h3>
            <canvas id="lineChart"></canvas>
        </div>

        <div class="card">
            <h3>Patients by Division</h3>
            <ul class="list">
                <li><i class="fa-solid fa-heart-pulse"></i> Cardiology <span>247</span></li>
                <li><i class="fa-solid fa-brain"></i> Neurology <span>164</span></li>
                <li><i class="fa-solid fa-scalpel"></i> Surgery <span>86</span></li>
            </ul>
        </div>

        <div class="card highlight">
            <h1>3,240</h1>
            <p>Patients this month</p>
            <canvas id="miniChart"></canvas>
        </div>

    </div>

</div>

<!-- CHART SCRIPTS -->
<script>
new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: ['Oct', 'Nov', 'Dec', 'Jan', 'Feb', 'Mar'],
        datasets: [
            {
                label: 'Inpatients',
                data: [2800, 3100, 4200, 2600, 2900, 3600],
                backgroundColor: '#7b3ff2'
            },
            {
                label: 'Outpatients',
                data: [1200, 1600, 800, 1100, 1400, 1000],
                backgroundColor: '#28d4a4'
            }
        ]
    }
});

new Chart(document.getElementById('genderChart'), {
    type: 'doughnut',
    data: {
        labels: ['Female', 'Male'],
        datasets: [{
            data: [55, 45],
            backgroundColor: ['#ff8c5a', '#7b3ff2']
        }]
    }
});

new Chart(document.getElementById('lineChart'), {
    type: 'line',
    data: {
        labels: ['7am', '8am', '9am', '10am', '11am', '12pm'],
        datasets: [{
            data: [40, 110, 70, 130, 90, 120],
            borderColor: '#ff8c5a',
            fill: false,
            tension: 0.4
        }]
    }
});

new Chart(document.getElementById('miniChart'), {
    type: 'line',
    data: {
        labels: ['14','15','16','17','18','19'],
        datasets: [{
            data: [120, 90, 140, 80, 110, 95],
            borderColor: '#fff',
            fill: false,
            tension: 0.4
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: {
            x: { display: false },
            y: { display: false }
        }
    }
});
</script>

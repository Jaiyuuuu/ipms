<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>IPMS Dashboard - Admin</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Segoe UI',sans-serif;
    background:#f4f6f9;
    color:#333;
}

/* SIDEBAR */

.sidebar{
    position:fixed;
    left:0;
    top:0;
    width:270px;
    height:100vh;
    background:linear-gradient(
        180deg,
        #5c2d2b,
        #7a4441
    );
    padding:30px 20px;
    color:white;
    box-shadow:5px 0 20px rgba(0,0,0,0.1);
    overflow-y:auto;
}

.sidebar h2{
    font-size:30px;
    margin-bottom:8px;
}

.sidebar p{
    color:#f5cccc;
    margin-bottom:35px;
    font-size:14px;
}

.sidebar ul{
    list-style:none;
}

.sidebar ul li{
    margin-bottom:12px;
}

.sidebar ul li a{
    display:flex;
    align-items:center;
    gap:12px;
    padding:14px 16px;
    border-radius:14px;
    text-decoration:none;
    color:white;
    transition:.3s;
    font-size:15px;
}

.sidebar ul li a:hover,
.sidebar ul li a.active{
    background:rgba(255,255,255,0.15);
    transform:translateX(5px);
}

/* MAIN */

.main{
    margin-left:270px;
    padding:30px;
}

/* TOPBAR */

.topbar{
    background:white;
    border-radius:22px;
    padding:30px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    margin-bottom:25px;
}

.topbar h1{
    color:#5c2d2b;
    margin-bottom:10px;
}

.topbar p{
    color:#666;
}

/* CARDS */

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:20px;
    margin-bottom:25px;
}

.card{
    background:white;
    padding:25px;
    border-radius:22px;
    box-shadow:0 10px 25px rgba(0,0,0,0.06);
    transition:.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.card h3{
    color:#777;
    margin-bottom:12px;
    font-size:15px;
}

.card p{
    font-size:36px;
    font-weight:700;
    color:#5c2d2b;
}

/* SECTION */

.section{
    background:white;
    border-radius:22px;
    padding:25px;
    margin-bottom:25px;
    box-shadow:0 10px 25px rgba(0,0,0,0.06);
}

.section h2{
    margin-bottom:20px;
    color:#5c2d2b;
}

/* NOTIFICATIONS */

.notifications{
    list-style:none;
}

.notifications li{
    padding:18px;
    border-radius:14px;
    background:#faf7f7;
    margin-bottom:15px;
    border-left:5px solid #5c2d2b;
}

/* TABLE */

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#fafafa;
    color:#555;
}

table th,
table td{
    padding:16px;
    border-bottom:1px solid #eee;
    text-align:left;
}

table tr:hover{
    background:#fafafa;
}

/* STATUS */

.status{
    padding:8px 14px;
    border-radius:30px;
    font-size:12px;
    font-weight:700;
}

.pending{
    background:#ffe7c2;
    color:#9b5a00;
}

.approved{
    background:#d8f5dc;
    color:#1f7a34;
}

.review{
    background:#dcecff;
    color:#1451a6;
}

/* PROGRESS */

.progress-container{
    margin-bottom:22px;
}

.progress-label{
    margin-bottom:10px;
    font-weight:600;
}

.progress-bar{
    width:100%;
    background:#e5e5e5;
    height:22px;
    border-radius:20px;
    overflow:hidden;
}

.progress{
    height:100%;
    background:linear-gradient(
        90deg,
        #5c2d2b,
        #b5655f
    );
    color:white;
    font-size:12px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:600;
}

/* AI */

.ai-box{
    background:#faf7f7;
    border-left:5px solid #5c2d2b;
    padding:22px;
    border-radius:16px;
    line-height:1.8;
}

/* HIDE ALL CONTENT */

.content-section{
    display:none;
}

/* SHOW ACTIVE CONTENT */

.content-section.active{
    display:block;
}

/* SETTINGS */

.settings-box{
    line-height:2;
}

/* MOBILE */

@media(max-width:900px){

    .sidebar{
        width:100%;
        height:auto;
        position:relative;
    }

    .main{
        margin-left:0;
    }

}

</style>

</head>

<body>

<!-- SIDEBAR -->

<x-sidebar />

<!-- MAIN -->

<div class="main">

    <div class="topbar">

        <h1>Integrated Performance Management System</h1>

        <p>
            Welcome back, Administrator.
        </p>

    </div>

    <!-- DASHBOARD -->

    <div id="dashboard" class="content-section active">

        <div class="cards">

            <div class="card">
                <h3>Total Employees</h3>
                <p>124</p>
            </div>

            <div class="card">
                <h3>Objectives Submitted</h3>
                <p>89</p>
            </div>

            <div class="card">
                <h3>Pending Approvals</h3>
                <p>18</p>
            </div>

            <div class="card">
                <h3>Completed Evaluations</h3>
                <p>84%</p>
            </div>

        </div>

        <div class="section">

            <h2>Admin Overview</h2>

            <p>
                The administrator manages employee performance records,
                monitors department submissions, oversees approvals,
                and generates system reports.
            </p>

        </div>

    </div>

    <!-- OBJECTIVE -->

    <div id="objective" class="content-section">

        <div class="section">

            <h2>Objective Setting</h2>

            <table>

                <tr>
                    <th>Department</th>
                    <th>Objective</th>
                    <th>Status</th>
                </tr>

                <tr>
                    <td>IT Department</td>
                    <td>Improve System Monitoring</td>
                    <td>
                        <span class="status approved">
                            Approved
                        </span>
                    </td>
                </tr>

                <tr>
                    <td>HR Department</td>
                    <td>Employee Training</td>
                    <td>
                        <span class="status pending">
                            Pending
                        </span>
                    </td>
                </tr>

            </table>

        </div>

    </div>

    <!-- PROGRESS -->

    <div id="progress" class="content-section">

        <div class="section">

            <h2>Progress Monitoring</h2>

            <div class="progress-container">

                <div class="progress-label">
                    Faculty Staff Progress
                </div>

                <div class="progress-bar">
                    <div class="progress" style="width:80%">
                        80%
                    </div>
                </div>

            </div>

            <div class="progress-container">

                <div class="progress-label">
                    Administrative Staff Progress
                </div>

                <div class="progress-bar">
                    <div class="progress" style="width:65%">
                        65%
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- APPROVAL -->

    <div id="approval" class="content-section">

        <div class="section">

            <h2>Approval Workflow</h2>

            <table>

                <tr>

                    <th>Employee</th>
                    <th>Document</th>
                    <th>Status</th>
                    <th>Evaluator</th>

                </tr>

                <tr>

                    <td>Maria Lopez</td>
                    <td>IPCR</td>
                    <td>
                        <span class="status pending">
                            Pending
                        </span>
                    </td>
                    <td>Dean</td>

                </tr>

                <tr>

                    <td>John Cruz</td>
                    <td>OPCR</td>
                    <td>
                        <span class="status approved">
                            Approved
                        </span>
                    </td>
                    <td>Supervisor</td>

                </tr>

            </table>

        </div>

    </div>

    <!-- EVALUATION -->

    <div id="evaluation" class="content-section">

        <div class="section">

            <h2>Performance Evaluations</h2>

            <table>

                <tr>
                    <th>Employee</th>
                    <th>Evaluation Score</th>
                </tr>

                <tr>
                    <td>Anna Reyes</td>
                    <td>92%</td>
                </tr>

                <tr>
                    <td>Mark Santos</td>
                    <td>88%</td>
                </tr>

            </table>

        </div>

    </div>

    <!-- DOCUMENT TRACKING -->

    <div id="tracking" class="content-section">

        <div class="section">

            <h2>Document Tracking</h2>

            <ul class="notifications">

                <li>
                    OPCR submitted by HR Department.
                </li>

                <li>
                    IPCR pending approval from Dean.
                </li>

                <li>
                    Performance Report uploaded successfully.
                </li>

            </ul>

        </div>

    </div>

    <!-- RECORDS -->

    <div id="records" class="content-section">

        <div class="section">

            <h2>Performance Records</h2>

            <table>

                <tr>
                    <th>Employee</th>
                    <th>Department</th>
                    <th>Record Status</th>
                </tr>

                <tr>
                    <td>Jane Doe</td>
                    <td>IT</td>
                    <td>Updated</td>
                </tr>

                <tr>
                    <td>Michael Cruz</td>
                    <td>HR</td>
                    <td>Archived</td>
                </tr>

            </table>

        </div>

    </div>

    <!-- ANALYTICS -->

    <div id="analytics" class="content-section">

        <div class="section">

            <h2>Analytics & Reports</h2>

            <p>
                Monthly completion rate increased by 10%.
            </p>

            <br>

            <p>
                Departments with delayed submissions:
                HR, Registrar, and Accounting.
            </p>

        </div>

    </div>

    <!-- AI -->

    <div id="ai" class="content-section">

        <div class="section">

            <h2>AI Insights</h2>

            <div class="ai-box">

                <p>
                    Employees with delayed submissions increased by 12% this month.
                </p>

                <br>

                <p>
                    Suggested Action:
                    Send automated reminders to departments with incomplete submissions.
                </p>

                <br>

                <p>
                    AI Recommendation:
                    Schedule additional monitoring sessions for departments with low completion rates.
                </p>

            </div>

        </div>

    </div>

    <!-- NOTIFICATIONS -->

    <div id="notifications" class="content-section">

        <div class="section">

            <h2>Recent Notifications</h2>

            <ul class="notifications">

                <li>
                    IPCR submission deadline is due in 2 days.
                </li>

                <li>
                    Dean approved Faculty Evaluation Report.
                </li>

                <li>
                    New analytics report generated successfully.
                </li>

                <li>
                    OPCR review meeting scheduled tomorrow.
                </li>

            </ul>

        </div>

    </div>

    <!-- SETTINGS -->

    <div id="settings" class="content-section">

        <div class="section">

            <h2>System Settings</h2>

            <div class="settings-box">

                <p>
                    ✔ Manage Users
                </p>

                <p>
                    ✔ Manage Departments
                </p>

                <p>
                    ✔ Configure Notifications
                </p>

                <p>
                    ✔ Backup Database
                </p>

                <p>
                    ✔ Generate Reports
                </p>

            </div>

        </div>

    </div>

</div>

<!-- JAVASCRIPT -->

<script>

const menuLinks =
document.querySelectorAll(".menu-link");

const sections =
document.querySelectorAll(".content-section");

menuLinks.forEach(link=>{

    link.addEventListener("click",function(e){

        e.preventDefault();

        menuLinks.forEach(item=>{
            item.classList.remove("active");
        });

        this.classList.add("active");

        const target =
        this.getAttribute("data-target");

        sections.forEach(section=>{
            section.classList.remove("active");
        });

        document
        .getElementById(target)
        .classList.add("active");

    });

});

</script>

</body>
</html>
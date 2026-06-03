<?php $__env->startSection('title', 'Faculty Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    <section id="dashboard" class="section content-section active">
        <div class="dashboard-top">
            <h1>Faculty Dashboard</h1>
            <p>Access your evaluation status, KPI progress, objectives, and recent feedback.</p>
            <?php if(isset($pendingIpcr) && $pendingIpcr > 0): ?>
                <div style="margin-top:16px; font-weight:600; color:#3a6b3a;">You have <?php echo e($pendingIpcr); ?> IPCR submission(s) pending Program Head approval.</div>
            <?php endif; ?>
            <?php if(isset($rejectedIpcr) && $rejectedIpcr > 0): ?>
                <div style="margin-top:8px; font-weight:600; color:#a63d3d;">You have <?php echo e($rejectedIpcr); ?> IPCR form(s) returned for revision.</div>
            <?php endif; ?>
        </div>

        <div class="cards">
            <a href="<?php echo e(route('faculty.ipcr.index')); ?>" class="card card-link">
                <h3>My IPCR Forms</h3>
                <p>Drafts & Submissions</p>
                <small>Open your IPCR dashboard to create, edit, save drafts, and submit evaluations.</small>
            </a>
            <a href="#results" class="card card-link">
                <h3>Current Evaluation Status</h3>
                <p>In Progress</p>
                <small>Review your current rating and supervisor feedback in the Evaluation Results section.</small>
            </a>
            <a href="#accomplishments" class="card card-link">
                <h3>Pending Tasks</h3>
                <p>6</p>
                <small>Complete remaining accomplishments, upload evidence, and submit reports before the deadline.</small>
            </a>
            <a href="#objectives" class="card card-link">
                <h3>Submission Deadline</h3>
                <p>May 31, 2026</p>
                <small>Finalize your targets and submit your IPCR items before the deadline.</small>
            </a>
            <a href="#ai" class="card card-link">
                <h3>AI Insights</h3>
                <p>3 suggestions</p>
                <small>Get AI-backed objective improvements and feedback recommendations.</small>
            </a>
            <a href="#notifications" class="card card-link">
                <h3>Recent Feedback</h3>
                <p>2 new comments</p>
                <small>Open notifications to view feedback and action items from your supervisor.</small>
            </a>
            <div class="card card-progress" onclick="document.getElementById('progress').scrollIntoView({behavior:'smooth'});" style="cursor:pointer;">
                <h3>Progress Monitoring</h3>
                <div class="card-progress-bars">
                    <div class="progress-item">
                        <div class="progress-label">KPI Completion</div>
                        <div class="progress-bar">
                            <div class="progress" style="width:72%;">72%</div>
                        </div>
                    </div>
                    <div class="progress-item">
                        <div class="progress-label">Submission</div>
                        <div class="progress-bar">
                            <div class="progress" style="width:84%;">84%</div>
                        </div>
                    </div>
                </div>
                <small>Track KPI completion and submission progress.</small>
            </div>
        </div>
    </section>

    <section id="profile" class="section">
        <h2>Profile Management</h2>
        <p>View and update your personal information.</p>
        <ul>
            <li>Personal details</li>
            <li>Position and department</li>
            <li>Update password and profile picture</li>
        </ul>
    </section>

    <section id="objectives" class="section">
        <h2>Performance Objectives (IPCR)</h2>
        <p>Manage your objectives in one place and keep work aligned to your KPIs.</p>
        <ul>
            <li><strong>Create objectives:</strong> define title, KPI, target, timeline, and weight.</li>
            <li><strong>Assigned KPIs:</strong> view the indicators linked to your tasks.</li>
            <li><strong>Edit drafts:</strong> save progress and continue later before submission.</li>
            <li><strong>Objective status:</strong> see whether each objective is Draft, Submitted, or Approved.</li>
        </ul>
        <table>
            <thead>
                <tr>
                    <th>Objective</th>
                    <th>KPI</th>
                    <th>Target</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Publish research article</td>
                    <td>Research Output</td>
                    <td>1 paper</td>
                    <td>Draft</td>
                </tr>
                <tr>
                    <td>Lead 2 training sessions</td>
                    <td>Professional Development</td>
                    <td>2 sessions</td>
                    <td>Submitted</td>
                </tr>
            </tbody>
        </table>
    </section>

    <section id="accomplishments" class="section">
        <h2>Accomplishment Submission</h2>
        <p>Upload evidence and submit accomplishment reports for each objective.</p>
        <ul>
            <li><strong>Upload documents:</strong> PDF, DOCX, and images.</li>
            <li><strong>Add evidence:</strong> attach supporting files and descriptions.</li>
            <li><strong>Submit reports:</strong> send accomplishments to your supervisor for review.</li>
            <li><strong>Draft uploads:</strong> save work and complete later.</li>
        </ul>
        <table>
            <thead>
                <tr>
                    <th>Accomplishment</th>
                    <th>Type</th>
                    <th>File</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Community outreach report</td>
                    <td>PDF</td>
                    <td>report.pdf</td>
                    <td>Pending</td>
                </tr>
                <tr>
                    <td>Student mentoring proof</td>
                    <td>Image</td>
                    <td>mentor.jpg</td>
                    <td>Submitted</td>
                </tr>
            </tbody>
        </table>
    </section>

    <section id="progress" class="section">
        <h2>Progress Monitoring</h2>
        <p>Track your KPI completion and submission progress.</p>
        <ul>
            <li><strong>Completion bar:</strong> check percentage of objectives completed.</li>
            <li><strong>Submission status:</strong> view which items are pending, approved, or returned.</li>
            <li><strong>Approval badges:</strong> identify quick wins and items needing revision.</li>
        </ul>
        <div class="progress-container">
            <div class="progress-label">KPI Completion</div>
            <div class="progress-bar">
                <div class="progress" style="width:72%;">72%</div>
            </div>
        </div>
        <div class="progress-container">
            <div class="progress-label">Submission Completion</div>
            <div class="progress-bar">
                <div class="progress" style="width:84%;">84%</div>
            </div>
        </div>
    </section>

    <section id="results" class="section">
        <h2>Evaluation Results</h2>
        <p>View your current scores, supervisor feedback, and recommendations.</p>
        <ul>
            <li><strong>Current rating:</strong> 83%</li>
            <li><strong>Supervisor comments:</strong> actionable notes to improve performance.</li>
            <li><strong>Final score:</strong> aggregated rating across your objectives.</li>
            <li><strong>Recommendations:</strong> next steps and targets for the next period.</li>
        </ul>
        <table>
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Score</th>
                    <th>Feedback</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Teaching</td>
                    <td>88%</td>
                    <td>Strong lesson planning and student engagement.</td>
                </tr>
                <tr>
                    <td>Research</td>
                    <td>79%</td>
                    <td>Submit research output evidence before next review.</td>
                </tr>
            </tbody>
        </table>
    </section>

    <section id="ai" class="section">
        <h2>AI Insights</h2>
        <p>Automated suggestions to strengthen your objectives and achievement plan.</p>
        <ul>
            <li><strong>Objective improvement:</strong> refine goals for clarity and measurability.</li>
            <li><strong>Submission guidance:</strong> add evidence types that increase evaluation score.</li>
            <li><strong>Performance tips:</strong> focus on high-impact KPIs and deliverables.</li>
        </ul>
        <div class="ai-box">
            <h3>Suggested improvements</h3>
            <ol>
                <li>Change “Publish research article” to “Publish one peer-reviewed research article in a Scopus-indexed journal.”</li>
                <li>Attach at least two evidence files for teaching and community engagement activities.</li>
                <li>Update your KPI progress weekly to keep your submission status current.</li>
            </ol>
        </div>
    </section>

    <section id="notifications" class="section">
        <h2>Notifications</h2>
        <p>Receive reminders, approval updates, and feedback alerts.</p>
        <ul>
            <li><strong>Submission reminders:</strong> upcoming deadlines and required actions.</li>
            <li><strong>Approval updates:</strong> notifications when reports are approved or rejected.</li>
            <li><strong>Feedback alerts:</strong> new comments from your supervisor.</li>
            <li><strong>System announcements:</strong> general IPMS messages and alerts.</li>
        </ul>
        <ul class="notifications">
            <li>Reminder: IPCR draft due in 3 days.</li>
            <li>Supervisor approved your research objective.</li>
            <li>New feedback received for accomplishment submission.</li>
        </ul>
    </section>

    <section id="history" class="section">
        <h2>Historical Records</h2>
        <p>Review past evaluations, downloaded reports, and rating history.</p>
        <ul>
            <li><strong>Previous evaluations:</strong> archived results from prior periods.</li>
            <li><strong>Download history:</strong> access past reports and submitted files.</li>
            <li><strong>Rating trends:</strong> compare performance over time.</li>
        </ul>
        <table>
            <thead>
                <tr>
                    <th>Period</th>
                    <th>Score</th>
                    <th>Outcome</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Q1 2026</td>
                    <td>81%</td>
                    <td>Approved</td>
                </tr>
                <tr>
                    <td>Q4 2025</td>
                    <td>79%</td>
                    <td>Approved</td>
                </tr>
            </tbody>
        </table>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Acer\Downloads\ipms-fixed-v2\ipms-main\resources\views/faculty/dashboard.blade.php ENDPATH**/ ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Attendance | OpControl Premium</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .shift-log-card {
            background: var(--bg-card);
            border-radius: 20px;
            border: 1px solid var(--glass-border);
            overflow: hidden;
        }

        .duration-badge {
            font-weight: 700;
            color: var(--primary);
            background: rgba(99, 102, 241, 0.1);
            padding: 4px 10px;
            border-radius: 50px;
            font-size: 0.8rem;
        }

        .time-box {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .time-label {
            font-size: 0.65rem;
            color: var(--text-dim);
            text-transform: uppercase;
        }

        .user-initials {
            width: 32px;
            height: 32px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.8rem;
        }
    </style>
</head>

<body>
    <div class="container animate-fade">
        <header class="top-nav">
            <a href="index.php" class="logo-link">
                <span class="logo-icon" style="font-size: 2rem; margin: 0;">🚀</span>
                <div>
                    <h2 style="font-size: 1.5rem;">OpControl</h2>
                    <p class="text-dim" style="font-size: 0.75rem;">Staff & Shift Reports</p>
                </div>
            </a>
            <div style="display: flex; gap: 10px; align-items: center;">
                <div class="user-badge" id="online-status">Online</div>
                <button onclick="App.logout()" class="btn btn-secondary"
                    style="width: auto; padding: 8px 16px;">Logout</button>
            </div>
        </header>

        <div class="dashboard-grid" style="grid-template-columns: 1fr;">
            <div class="shift-log-card">
                <div
                    style="padding: 20px; border-bottom: 1px solid var(--glass-border); display: flex; justify-content: space-between; align-items: center;">
                    <h3 style="margin: 0;">Shift History & Duration</h3>
                    <div style="font-size: 0.8rem; color: var(--text-dim);">Real-time tracking of staff hours</div>
                </div>
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="text-align: left; background: rgba(255,255,255,0.02);">
                                <th style="padding: 16px;">Employee</th>
                                <th style="padding: 16px;">Role</th>
                                <th style="padding: 16px;">Check-In</th>
                                <th style="padding: 16px;">Check-Out</th>
                                <th style="padding: 16px;">Total Hours</th>
                                <th style="padding: 16px;">Est. Pay</th>
                                <th style="padding: 16px;">Status</th>
                            </tr>
                        </thead>
                        <tbody id="shift-table-body">
                            <!-- Rows filled via JS -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Rate Management (Admin/Owner Only) -->
            <div class="shift-log-card" id="rate-management-card" style="display: none; margin-top: 30px;">
                <div style="padding: 20px; border-bottom: 1px solid var(--glass-border);">
                    <h3 style="margin: 0;">💰 Pay Rate Management</h3>
                    <p class="text-dim" style="font-size: 0.8rem; margin-top: 5px;">Set hourly rates for staff and
                        managers.</p>
                </div>
                <div style="padding: 20px;">
                    <div id="staff-rate-list" class="dashboard-grid"
                        style="grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 15px;">
                        <!-- Staff rates injected here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/app.js"></script>
    <script>
        const currentUser = JSON.parse(localStorage.getItem('op_user'));

        async function loadShifts() {
            try {
                const shifts = await App.apiCall('../api/shifts/history.php');
                const tbody = document.getElementById('shift-table-body');

                if (shifts.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="7" style="padding: 40px; text-align: center; color: var(--text-dim);">No shift logs found.</td></tr>';
                    return;
                }

                tbody.innerHTML = shifts.map(s => {
                    const checkIn = new Date(s.check_in).toLocaleString();
                    const checkOut = s.check_out ? new Date(s.check_out).toLocaleString() : '---';
                    const isActive = !s.check_out;
                    const duration = parseFloat(s.duration_hours).toFixed(2);
                    const pay = (parseFloat(s.duration_hours) * parseFloat(s.hourly_rate)).toFixed(2);
                    const initials = s.user_name.split(' ').map(n => n[0]).join('').toUpperCase();

                    return `
                         <tr style="border-bottom: 1px solid var(--glass-border);">
                             <td style="padding: 16px;">
                                 <div style="display: flex; align-items: center; gap: 12px;">
                                     <div class="user-initials">${initials}</div>
                                     <div style="font-weight: 600;">${s.user_name}</div>
                                 </div>
                             </td>
                             <td style="padding: 16px;"><span class="text-dim" style="font-size: 0.8rem;">${s.user_role}</span></td>
                             <td style="padding: 16px;">
                                 <div class="time-box">
                                     <span class="time-label">Started</span>
                                     <span>${checkIn}</span>
                                 </div>
                             </td>
                             <td style="padding: 16px;">
                                 <div class="time-box">
                                     <span class="time-label">${isActive ? 'Active Now' : 'Ended'}</span>
                                     <span>${checkOut}</span>
                                 </div>
                             </td>
                             <td style="padding: 16px;">
                                 <span class="duration-badge">${duration} hrs</span>
                             </td>
                             <td style="padding: 16px;">
                                 <strong style="color: var(--success);">$${pay}</strong>
                                 <div style="font-size: 0.65rem; color: var(--text-dim);">@ $${s.hourly_rate}/hr</div>
                             </td>
                             <td style="padding: 16px;">
                                 <span class="status-indicator ${isActive ? 'status-online' : 'status-offline'}" style="padding: 4px 10px; font-size: 0.7rem;">
                                     ${isActive ? 'On Shift' : 'Completed'}
                                 </span>
                             </td>
                         </tr>
                     `;
                }).join('');

                if (currentUser.role === 'owner') {
                    document.getElementById('rate-management-card').style.display = 'block';
                    loadStaffRates();
                }
            } catch (e) {
                console.error(e);
                document.getElementById('shift-table-body').innerHTML = `<tr><td colspan="7" style="padding: 20px; color: var(--danger); text-align: center;">${e.message}</td></tr>`;
            }
        }

        async function loadStaffRates() {
            try {
                const staff = await App.apiCall('../api/staff/list.php');
                const container = document.getElementById('staff-rate-list');

                container.innerHTML = staff.map(u => `
                     <div style="background: rgba(255,255,255,0.02); padding: 15px; border-radius: 12px; border: 1px solid var(--glass-border);">
                         <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                             <div>
                                 <div style="font-weight: 700;">${u.name}</div>
                                 <div style="font-size: 0.75rem; color: var(--text-dim);">${u.role}</div>
                             </div>
                             <div style="text-align: right;">
                                 <div style="font-size: 0.7rem; color: var(--text-dim);">Current Rate</div>
                                 <div style="font-weight: 700; color: var(--primary);">SH ${u.hourly_rate}/hr</div>
                             </div>
                         </div>
                         <div style="display: flex; gap: 8px;">
                             <input type="number" step="0.5" id="rate-input-${u.id}" value="${u.hourly_rate}" 
                                 style="flex: 1; padding: 8px; border-radius: 8px; background: var(--glass); border: 1px solid var(--glass-border); color: white;">
                             <button onclick="updateRate(${u.id})" class="btn btn-primary" style="width: auto; padding: 8px 15px; font-size: 0.8rem;">Save</button>
                         </div>
                     </div>
                 `).join('');
            } catch (e) {
                console.error(e);
            }
        }

        async function updateRate(userId) {
            const newRate = document.getElementById(`rate-input-${userId}`).value;
            try {
                await App.apiCall('../api/staff/update_rate.php', 'POST', {
                    user_id: userId,
                    hourly_rate: newRate
                });
                App.showAlert('Rate updated successfully', 'success');
                loadShifts(); // Refresh table and rates
            } catch (e) {
                App.showAlert(e.message, 'danger');
            }
        }

        loadShifts();
    </script>
</body>

</html>
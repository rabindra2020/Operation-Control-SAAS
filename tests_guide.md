# 🧪 System Testing Suite

Use these test cases to verify the functionality, security, and "Hero" features of your system.

## 1. Authentication & Security (Role-Based Access)
| Step | Action | Expected Result |
| :--- | :--- | :--- |
| **1.1** | Login as `admin` | Full Dashboard access. Sees all 5 Quick Actions, Predictive AI, and Punctual Staff. |
| **1.2** | Login as `manager` | Sees 4 Quick Actions (Check In/Out, Waste, Reports). Sees Predictive AI. |
| **1.3** | Login as `alice` | Sees 3 Quick Actions (Check In/Out, Waste). Predictive AI and Punctual Staff are hidden. |
| **1.4** | Logout | Redirects to login page and clears session history. |

## 2. Shift & Attendance Tracking
| Step | Action | Expected Result |
| :--- | :--- | :--- |
| **2.1** | Click "Check In" as `alice` | Alert displays "Shift Started!". Status indicator changes to "Online". |
| **2.2** | Click "Check Out" as `alice` | Alert displays "Shift Ended!". |
| **2.3** | View Reports (`staff_shifts.php`) | Admin/Manager should see `Alice Staff` entry with correct Start/End times and calculated duration. |

## 3. Food Waste & Predictive AI
| Step | Action | Expected Result |
| :--- | :--- | :--- |
| **3.1** | Log Waste (e.g., 5 units of 'Gourmet Burger') | Item appears instantly in the "Recent Waste" list on the dashboard. |
| **3.2** | Multiple Waste Logs | If the same item is wasted 3+ times, a warning alert should appear in the "Live Alerts" feed. |
| **3.3** | Check "Predictive Insights" | Card should display "AI Suggested" advice (e.g., "Reduce prep for Gourmet Burger") based on the logs. |

## 4. Menu Management (CMS)
| Step | Action | Expected Result |
| :--- | :--- | :--- |
| **4.1** | Add "New Dish" in `menu_manage.php` | Modal saves successfully. Item appears in the table. |
| **4.2** | Edit existing dish price | Change $18.50 to $20.00. Table updates instantly. |
| **4.3** | Toggle Availability | Set a dish to "Unavailable". It should disappear from the standard QR Menu. |

## 5. QR Menu & Real-Time Alerts
| Step | Action | Expected Result |
| :--- | :--- | :--- |
| **5.1** | Open `menu.php?id=1` | View the customer-facing menu. Categories should filter correctly. |
| **5.2** | Submit Feedback (1 Star) | Customer clicks "Rate" -> chooses 1 star -> Submit. |
| **5.3** | Verify Manager Alert | Switch back to Admin Dashboard. A "Live Alert" (⚠️ Low Rating) should appear in the feed. |

## 6. Staff Gamification
| Step | Action | Expected Result |
| :--- | :--- | :--- |
| **6.1** | Complete Shift/Tasks | Perform check-out as staff multiple times. |
| **6.2** | Check Leaderboard | The user's score in the "Team Leaderboard" card should increase. |
| **6.3** | Punctual Staff Card | The staff member with the most shifts should appear in the "Punctual Staff" list on the Admin view. |

---

### 💡 Pro-Tip for Fast Testing:
1. Use **Private/Incognito** windows to stay logged in as Admin and Staff simultaneously.
2. If you see "No data yet", trigger a few **Waste Logs** and **Check-Ins** to populate the charts and lists!

<?php
session_start();
error_reporting(0);
include('include/config.php');
if(strlen($_SESSION['id']==0)) {
 header('location:logout.php');
}
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<title>Admin | Doctor Schedule Calendar</title>
		<link href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css" />
		<link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
		<link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
		<link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">
		<link href="vendor/animate.css/animate.min.css" rel="stylesheet" media="screen">
		<link href="vendor/perfect-scrollbar/perfect-scrollbar.min.css" rel="stylesheet" media="screen">
		<link href="vendor/switchery/switchery.min.css" rel="stylesheet" media="screen">
		<link rel="stylesheet" href="assets/css/styles.css">
		<link rel="stylesheet" href="assets/css/plugins.css">
		<link rel="stylesheet" href="assets/css/themes/theme-1.css" id="skin_color" />
		<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet">
		<style>
			#calendar {
				background: #fff;
				padding: 15px;
				border: 1px solid #e8e8e8;
				border-radius: 4px;
				min-height: 620px;
				position: relative;
				z-index: 2;
			}
			/* FullCalendar v6: keep events clearly draggable (admin theme can interfere on touch / hybrid devices) */
			#calendar .fc .fc-daygrid-body,
			#calendar .fc .fc-timegrid-body {
				pointer-events: auto;
			}
			#calendar .fc-event,
			#calendar .fc-event .fc-event-main {
				cursor: grab !important;
				-webkit-user-select: none;
				user-select: none;
				touch-action: none;
			}
			#calendar .fc .fc-non-business {
				cursor: default;
			}
		</style>
	</head>
	<body>
		<div id="app">
			<?php include('include/sidebar.php');?>
			<div class="app-content">
				<?php include('include/header.php');?>
				<div class="main-content" >
					<div class="wrap-content container" id="container">
						<section id="page-title">
							<div class="row">
								<div class="col-sm-8">
									<h1 class="mainTitle">Admin | Doctor Schedule Calendar</h1>
								</div>
								<ol class="breadcrumb">
									<li><span>Admin</span></li>
									<li class="active"><span>Doctor Schedule Calendar</span></li>
								</ol>
							</div>
						</section>

						<div class="container-fluid container-fullw bg-white">
							<div class="alert alert-info">
								<strong>Drag (reschedule):</strong> Use a normal left-click: press on a <strong>blue</strong> (Pending) block, <em>keep the button down</em>, move to another day/time, then release. <strong>Do not hold Shift while dragging.</strong><br>
								Switch to <strong>Week</strong> or <strong>Day</strong> (top right) to drag and change the <em>clock time</em>. In <strong>Month</strong> view you mainly change the <em>date</em> (time is kept).<br>
								Green (Done) and red (Canceled) blocks cannot be moved.<br>
								<strong>Patient file:</strong> <strong>Double-click</strong> an event to open that user’s appointments page in a new tab (separate from dragging).
							</div>
							<div id="calendar"></div>
						</div>
					</div>
				</div>
			</div>
			<?php include('include/footer.php');?>
			<?php include('include/setting.php');?>
		</div>

		<script src="vendor/jquery/jquery.min.js"></script>
		<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
		<script src="vendor/modernizr/modernizr.js"></script>
		<script src="vendor/jquery-cookie/jquery.cookie.js"></script>
		<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
		<script src="vendor/switchery/switchery.min.js"></script>
		<script src="assets/js/main.js"></script>
		<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
		<script>
			jQuery(document).ready(function() {
				Main.init();
			});

			document.addEventListener('DOMContentLoaded', function() {
				var calendarEl = document.getElementById('calendar');
				var eventsUrl = new URL('get-appointments-calendar.php', window.location.href).href;
				var updateUrl = new URL('update-appointment-schedule.php', window.location.href).href;

				var calendar = new FullCalendar.Calendar(calendarEl, {
					initialView: 'dayGridMonth',
					height: 'auto',
					contentHeight: 560,
					headerToolbar: {
						left: 'prev,next today',
						center: 'title',
						right: 'dayGridMonth,timeGridWeek,timeGridDay'
					},
					editable: true,
					eventStartEditable: true,
					eventDurationEditable: false,
					nowIndicator: true,
					/* Without this, many laptops/tablets wait ~1s “long press” before a drag starts */
					eventLongPressDelay: 0,
					longPressDelay: 0,
					eventDragMinDistance: 0,
					events: eventsUrl,
					eventDrop: function(info) {
						var start = info.event.start;
						if (info.view.type === 'dayGridMonth' && info.oldEvent.start && start) {
							var old = info.oldEvent.start;
							var merged = new Date(start.getTime());
							merged.setHours(old.getHours(), old.getMinutes(), old.getSeconds(), old.getMilliseconds());
							info.event.setStart(merged);
							start = merged;
						}

						var payload = {
							id: info.event.id,
							start: start ? start.toISOString() : ''
						};

						fetch(updateUrl, {
							method: 'POST',
							headers: {'Content-Type': 'application/x-www-form-urlencoded'},
							body: new URLSearchParams(payload).toString(),
							credentials: 'same-origin'
						})
						.then(function(response) { return response.text(); })
						.then(function(text) {
							try {
								return JSON.parse(text);
							} catch (e) {
								console.error('Bad JSON from server:', text);
								throw new Error('Server error');
							}
						})
						.then(function(data) {
							if (!data.success) {
								alert(data.message || 'Unable to update appointment');
								info.revert();
							}
						})
						.catch(function() {
							alert('Network error while updating appointment');
							info.revert();
						});
					},
					eventDidMount: function(info) {
						if (info.event.extendedProps.isDone || info.event.extendedProps.isCanceled) {
							info.el.style.opacity = '0.65';
						}
						if (info.event.startEditable === false) {
							info.el.style.cursor = 'default';
						}
						var patientUrl = info.event.extendedProps.patientUrl;
						if (patientUrl) {
							info.el.setAttribute('title', 'Drag to reschedule. Double-click to open patient appointments.');
							info.el.addEventListener('dblclick', function(ev) {
								ev.preventDefault();
								ev.stopPropagation();
								window.open(new URL(patientUrl, window.location.href).href, '_blank');
							});
						}
					}
				});
				calendar.render();
			});
		</script>
	</body>
</html>

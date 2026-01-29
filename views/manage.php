<h1>Manage Events</h1>
<?= flashdata() ?>
<p><?= anchor('events/create', 'Create New Event', array('class' => 'button alt')) ?></p>

<?php
if (empty($events)) {
    return;
}
?>

<table>
	<thead>
		<tr>
			<th>Event Name</th>
			<th>Event Location</th>
			<th>Event Start</th>
			<th>Action</th>
		</tr>
	</thead>
	<tbody>
	<?php
	foreach($events as $event) { ?>
		<tr>
			<td><?= out($event->event_name) ?></td>
			<td><?= out($event->event_location) ?></td>
			<td><?= $event->event_start ?></td>
			<td class="text-center"><?php
			echo anchor('events/create/'.$event->id, 'Edit');
			?></td>
		</tr>
	<?php
	}
	?>
	</tbody>
</table>
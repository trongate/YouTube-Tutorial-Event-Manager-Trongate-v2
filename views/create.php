<h1><?= $headline ?></h1>
<?= validation_errors() ?>
<div class="card">
    <div class="card-heading">Event Details</div>
    <div class="card-body">
        <?php
        echo form_open($form_location);

        echo form_label('Event Name');
        $event_attr = [
            'placeholder' => 'Event name...',
            'autocomplete' => 'off'
        ];
        echo form_input('event_name', $event_name, $event_attr);

        echo form_label('Event Location');
        $location_attr = [
            'placeholder' => 'Event location...',
            'autocomplete' => 'off'
        ];
        echo form_input('event_location', $event_location, $location_attr);

        echo form_label('Event Start');
        echo form_datetime_local('event_start', $event_start);

        echo '<div class="text-center">';
        echo anchor('events/manage', 'Cancel', array('class' => 'button alt'));

        if ($update_id > 0) {
            echo anchor('events/confirm_delete/'.$update_id, 'Delete', array('class' => 'button danger'));
        }

        echo form_submit('submit', 'Submit');
        echo '</div>';

        echo form_close();
        ?>
    </div>
</div>
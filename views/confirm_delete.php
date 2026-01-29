<h1>Are You Sure?</h1>
<div class="card">
    <div class="card-heading danger">
        Confirm Delete
    </div>
    <div class="card-body">
        <p class="text-center">You are about to delete a record.  This cannot be undone!</p>
        <?php
        echo form_open('events/submit_delete');
        echo form_hidden('update_id', $update_id);

        echo '<div class="text-center">';
        echo anchor('events/create/'.$update_id, 'Cancel', array('class' => 'button alt'));
        echo form_submit('submit', 'Delete Now', array('class' => 'danger'));
        echo '</div>';

        echo form_close();
        ?>
    </div>
</div>
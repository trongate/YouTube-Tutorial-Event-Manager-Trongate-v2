<?php
/**
 * Events controller.
 */
class Events extends Trongate {

    /**
     * Events constructor.
     */
    public function __construct() {
        parent::__construct();
        $this->trongate_security->make_sure_allowed();
    }

    /**
     * Display the events management page.
     */
    public function manage(): void {
        /** @var array<string, mixed> $data */
        $data = [
            'events' => $this->model->get_events(),
            'view_module' => 'events',
            'view_file' => 'manage'
        ];

        $this->templates->admin($data);
    }

    /**
     * Create or update an event.
     */
    public function create(): void {
        $update_id = segment(3, 'int');
        $submit = post('submit');

        if (($submit === 'Submit') || ($update_id === 0)) {
            /** @var array<string, mixed> $data */
            $data = $this->model->get_data_from_post();
        } else {
            /** @var object|false $record_obj */
            $record_obj = $this->model->get_event($update_id);

            if ($record_obj === false) {
                redirect('events/not_found');
            }

            /** @var array<string, mixed> $data */
            $data = (array) $record_obj;
            $data['event_start'] = $this->model->mysql_to_datetime_local($data['event_start']);
        }

        $data['update_id'] = $update_id;
        $data['headline'] = ($update_id === 0) ? 'Create Event' : 'Update Event';
        $data['form_location'] = str_replace('/create', '/submit', current_url());
        $data['view_module'] = 'events';
        $data['view_file'] = 'create';

        $this->templates->admin($data);
    }

    /**
     * Confirm deletion of an event.
     */
    public function confirm_delete(): void {
        $update_id = segment(3, 'int');

        /** @var object|false $record_obj */
        $record_obj = $this->model->get_event($update_id);

        if ($record_obj === false) {
            redirect('events/not_found');
        }

        /** @var array<string, mixed> $data */
        $data = [
            'update_id' => $update_id,
            'view_module' => 'events',
            'view_file' => 'confirm_delete'
        ];

        $this->templates->admin($data);
    }

    /**
     * Display a 404 not found page.
     */
    public function not_found(): void {
        http_response_code(404);

        /** @var array<string, mixed> $data */
        $data = [
            'view_module' => 'events',
            'view_file' => 'not_found'
        ];

        $this->templates->admin($data);
    }

    /**
     * Handle event form submission.
     */
    public function submit(): void {

        $this->validation->set_rules('event_name', 'event name', 'required|min_length[5]|max_length[95]');
        $this->validation->set_rules('event_location', 'event location', 'required|max_length[95]');
        $this->validation->set_rules('event_start', 'event start', 'required|valid_datetime_local');

        /** @var bool $result */
        $result = $this->validation->run();

        if ($result === true) {

            $update_id = segment(3, 'int');

            /** @var array<string, mixed> $data */
            $data = $this->model->get_data_from_post();
            $data['event_start'] = $this->model->datetime_local_to_mysql($data['event_start']);

            if ($update_id === 0) {
                $this->db->insert($data, 'events');
                set_flashdata('The event was successfully created.');
            } else {
                $this->db->update($update_id, $data, 'events');
                set_flashdata('The event was successfully updated.');
            }

            redirect('events/manage');

        } else {
            $this->create();
        }
    }

    /**
     * Handle deletion of an event.
     */
    public function submit_delete(): void {
        $update_id = (int) post('update_id');

        $this->db->delete($update_id, 'events');
        set_flashdata('The event was successfully deleted.');
        redirect('events/manage');
    }

}
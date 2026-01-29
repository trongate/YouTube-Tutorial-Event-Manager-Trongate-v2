<?php
/**
 * Events model.
 */
class Events_model extends Model {

    /**
     * Get all events with formatted start dates.
     *
     * @return object[]
     */
    public function get_events(): array {
        /** @var object[] $events */
        $events = $this->db->get('event_start', 'events');

        foreach ($events as $key => $value) {
            /** @var string $event_start */
            $event_start = $value->event_start;

            /** @var DateTime $event_start_obj */
            $event_start_obj = new DateTime($event_start);

            $events[$key]->event_start = $event_start_obj->format('l jS F Y \a\t H:i');
        }

        return $events;
    }

    /**
     * Get a single event by ID.
     *
     * @param int|string $update_id
     * @return object|false
     */
    public function get_event(int|string $update_id): object|false {
        /** @var object|false $event_obj */
        $event_obj = $this->db->get_where($update_id, 'events');

        return $event_obj;
    }

    /**
     * Get event data from POST.
     *
     * @return array<string, string>
     */
    public function get_data_from_post(): array {

        /** @var array<string, string> $data */
        $data = [
            'event_name' => post('event_name', true),
            'event_location' => post('event_location', true),
            'event_start' => post('event_start', true)
        ];

        return $data;
    }

    /**
     * Convert a MySQL datetime string to datetime-local format.
     *
     * @param string|null $mysql_datetime
     * @return string
     */
    public function mysql_to_datetime_local(?string $mysql_datetime): string {
        if (empty($mysql_datetime) || $mysql_datetime === '0000-00-00 00:00:00') {
            return '';
        }

        return str_replace(' ', 'T', substr($mysql_datetime, 0, 16));
    }

    /**
     * Convert a datetime-local string to MySQL datetime format.
     *
     * @param string|null $datetime_local
     * @return string
     */
    public function datetime_local_to_mysql(?string $datetime_local): string {
        if (empty($datetime_local)) {
            return '';
        }

        return str_replace('T', ' ', $datetime_local) . ':00';
    }

}
<?php

namespace App\Support;

class TaskModuleConfig
{
    /**
     * Shared by the tasks list, Kanban board and timeline.
     *
     * @return array<string, mixed>
     */
    public static function make(string $key): array
    {
        return [
            'key' => $key,
            'resource' => 'tasks',
            'needs' => ['users'],
            'eventScoped' => true,
            'searchKeys' => ['title', 'owner', 'stream', 'priority'],
            'tones' => ['Done' => 'positive', 'In progress' => 'pending', 'Review' => 'pending', 'To do' => 'neutral', 'High' => 'pending', 'Medium' => 'neutral', 'Low' => 'neutral'],
            'defaults' => [
                'event_id' => null, 'title' => '', 'status' => 'To do', 'priority' => 'Medium', 'owner_id' => null,
                'workstream' => '', 'start_on' => '', 'due_on' => '', 'tags' => '', 'is_milestone' => false, 'depends_on_id' => null,
            ],
        ];
    }
}

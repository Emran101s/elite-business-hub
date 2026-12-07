<?php

/*
 * Single source for the module rail, floating dock, workspace panes and Quick Actions.
 * Order and icons follow design-reference/orbit-v4-starter.jsx. "tasks" is the one
 * addition: the handoff specification requires it and the starter omits it.
 */
return [

    'modules' => [
        'people' => ['label' => 'People', 'icon' => 'users', 'summary' => 'The people involved in the active event will appear here.'],
        'users' => ['label' => 'Users list', 'icon' => 'users', 'summary' => 'Team members, roles and access will be managed here.'],
        'clients' => ['label' => 'Clients list', 'icon' => 'building-2', 'summary' => 'Client accounts, contacts and activity history will be managed here.'],
        'calendar' => ['label' => 'Calendar', 'icon' => 'calendar-days', 'summary' => 'Month, week and agenda views of the event schedule will appear here.'],
        'tasks' => ['label' => 'Tasks list', 'icon' => 'list-checks', 'summary' => 'Event tasks with owners, priorities and due dates will appear here.'],
        'board' => ['label' => 'Task board', 'icon' => 'square-kanban', 'summary' => 'The To do, In progress, Review and Done board will appear here.'],
        'timeline' => ['label' => 'Timeline', 'icon' => 'clock-3', 'summary' => 'Workstreams, milestones and dependencies will appear here.'],
        'crm' => ['label' => 'CRM', 'icon' => 'contact-round', 'summary' => 'The sales pipeline and forecast will appear here.'],
        'invoice' => ['label' => 'Invoice', 'icon' => 'receipt', 'summary' => 'Invoice documents will be prepared and printed here.'],
        'sales-order' => ['label' => 'Sales order', 'icon' => 'file-text', 'summary' => 'Sales order documents will be prepared and printed here.'],
        'cards' => ['label' => 'Cards', 'icon' => 'layout-grid', 'summary' => 'Operational and summary cards will be collected here.'],
    ],

    'dock' => ['people', 'users', 'clients', 'calendar', 'board'],

    'quick_actions' => ['people', 'users', 'clients', 'calendar'],

    'widgets' => [
        'pulse' => 'Event Pulse',
        'actions' => 'Quick Actions',
        'notes' => 'Mission Notes',
        'checkpoint' => 'Checkpoint',
    ],

    // Activity timeline types and their icons.
    'activity_types' => [
        'Call' => 'phone',
        'Email' => 'mail',
        'Meeting' => 'users',
        'Proposal' => 'file-text',
        'Note' => 'sticky-note',
        'Follow-up' => 'bell',
        'Status change' => 'refresh-cw',
    ],

    // Shown on printed invoices and sales orders. Nothing is invented when these are empty.
    'company' => [
        'name' => env('ORBIT_COMPANY_NAME'),
        'address' => env('ORBIT_COMPANY_ADDRESS'),
        'email' => env('ORBIT_COMPANY_EMAIL'),
        'phone' => env('ORBIT_COMPANY_PHONE'),
        'tax_number' => env('ORBIT_COMPANY_TAX_NUMBER'),
    ],

    // Spec default: People on the left, Calendar on the right, 60:40.
    'default_panes' => ['left' => 'people', 'right' => 'calendar'],

];

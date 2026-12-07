import Alpine from 'alpinejs';
import dataStore from './data-store';
import dataTable from './data-table';
import documentView from './document-view';
import resourceList from './resource-list';
import shell from './shell';
import { calendarView, overviewView, pipelineView, taskView } from './views';

Alpine.data('orbitShell', shell);
Alpine.data('dataTable', dataTable);
Alpine.data('resourceList', resourceList);
Alpine.data('documentView', documentView);
Object.entries({ calendarView, overviewView, pipelineView, taskView }).forEach(([name, view]) => Alpine.data(name, view));
Alpine.store('data', dataStore());

window.Alpine = Alpine;
Alpine.start();

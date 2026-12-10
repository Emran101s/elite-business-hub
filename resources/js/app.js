import Alpine from 'alpinejs';
import createConfirm from './confirm';
import dataStore from './data-store';
import dataTable from './data-table';
import { backdropClose, confirmHost } from './dialogs';
import documentView from './document-view';
import eventEditor from './event-editor';
import resourceList from './resource-list';
import shell from './shell';
import { calendarView, overviewView, pipelineView, taskView } from './views';

Alpine.data('orbitShell', shell);
Alpine.data('dataTable', dataTable);
Alpine.data('resourceList', resourceList);
Alpine.data('documentView', documentView);
Alpine.data('eventEditor', eventEditor);
Alpine.data('confirmHost', confirmHost);
Alpine.directive('backdrop-close', backdropClose);
Object.entries({ calendarView, overviewView, pipelineView, taskView }).forEach(([name, view]) => Alpine.data(name, view));
Alpine.store('data', dataStore());
Alpine.store('confirm', createConfirm());

window.Alpine = Alpine;
Alpine.start();

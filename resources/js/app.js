import Alpine from 'alpinejs';
import dataStore from './data-store';
import dataTable from './data-table';
import resourceList from './resource-list';
import shell from './shell';

Alpine.data('orbitShell', shell);
Alpine.data('dataTable', dataTable);
Alpine.data('resourceList', resourceList);
Alpine.store('data', dataStore());

window.Alpine = Alpine;
Alpine.start();

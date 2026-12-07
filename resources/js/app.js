import Alpine from 'alpinejs';
import dataTable from './data-table';
import shell from './shell';

Alpine.data('orbitShell', shell);
Alpine.data('dataTable', dataTable);

window.Alpine = Alpine;
Alpine.start();

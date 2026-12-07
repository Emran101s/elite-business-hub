import Alpine from 'alpinejs';
import shell from './shell';

Alpine.data('orbitShell', shell);

window.Alpine = Alpine;
Alpine.start();

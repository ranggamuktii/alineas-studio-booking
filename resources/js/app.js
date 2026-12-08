import './bootstrap';
import './echo';

import Alpine from 'alpinejs';
import studioBooking from './studio-booking';

window.Alpine = Alpine;
Alpine.data('studioBooking', studioBooking);

Alpine.start();

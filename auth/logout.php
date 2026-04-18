<?php

logout_user();
set_flash('success', 'Sesi login telah diakhiri.');
redirect_to('home');

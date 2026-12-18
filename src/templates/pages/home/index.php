<?php

renderSection('intro', $args['intro-section']);
renderSection('practices', $args['practices-section']);
renderSection('clients', $args['clients-section'] ?? []);
renderSection('approach', $args['approach-section'] ?? []);
renderSection('advantages', $args['advantages-section']);
renderSection('>founder');
renderSection('latest-news', $args['latest-news-section']);

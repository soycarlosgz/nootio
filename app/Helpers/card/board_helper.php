<?php

// Helper for boards cards

function generateSlug(String $string){

    // Replaceto -
    $slug = preg_replace('/[^a-zA-Z0-9]/u', '-', $string);

    // Trim clusters of -
    $slug = preg_replace('/-+/', '-', $slug);

    // Clean ends
    $slug = trim($slug, '-');

    return strtolower($slug);
}

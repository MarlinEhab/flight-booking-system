<?php

function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validate_length($value, $min = 1) {
    return strlen(trim($value)) >= $min;
}

function validate_required($value) {
    return trim($value) !== '';
}
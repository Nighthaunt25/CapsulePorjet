<?php
function redirectTo($path)
{
	header('Location: ' . $path);
}

function render($path, $template = false, $data = [])
{
	extract($data);
	if ($template) {
		require "templates/$path.php";
	} else {
		require "views/$path.php";
	}
}

function verifDate($date)
{
    if (!is_string($date)) {
        return false;
    }

    $timezone = new DateTimeZone('Europe/Paris');

    $objetDate = DateTimeImmutable::createFromFormat('!Y-m-d', $date, $timezone);

    if ($objetDate === false || $objetDate->format('Y-m-d') !== $date) {
        return false;
    }

    $aujourdHui = new DateTimeImmutable('today', $timezone);

    return $objetDate < $aujourdHui;
}
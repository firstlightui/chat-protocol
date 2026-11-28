<?php

function v1Fixture(string $name): array
{
    return json_decode(file_get_contents(__DIR__.'/../fixtures/v1/'.$name), true, flags: JSON_THROW_ON_ERROR);
}

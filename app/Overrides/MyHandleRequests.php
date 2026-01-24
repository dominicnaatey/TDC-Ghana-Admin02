<?php

namespace App\Overrides;

use Livewire\Mechanisms\HandleRequests\HandleRequests;

class MyHandleRequests extends HandleRequests
{
    public function getUpdateUri()
    {
        // Force the update URI to be the full URL including subdirectory
        return route('livewire.update');
    }
}
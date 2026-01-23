<?php

namespace App\Overrides;

use Livewire\Mechanisms\HandleRequests\HandleRequests;

class MyHandleRequests extends HandleRequests
{
    public function getUpdateUri()
    {
        // Force absolute URL for subdirectory support
        $routeName = 'livewire.update';
        
        if ($this->updateRoute) {
            $routeName = $this->updateRoute->getName();
        }

        return route($routeName, [], true);
    }
}

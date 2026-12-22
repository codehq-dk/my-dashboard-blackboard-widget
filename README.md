# my-dashboard-blacboard-widget
Mydashboard blackboard widget

![Screenshot](screenshot.png)

# Purpose
Use this widget to write small messages black board style

# Installation
```bash
composer require-dev codehq-dk/my-dashboard-blackboard-widget 
```

# Setup

```php
<?php

class WidgetsProvider implements Provider
{
    ...
    
    public function register(ContainerInterface $container): void
    {
        ...
        
        // Register types - external Widget types from composer packages
        $this->registerWidgetFromComposerPackage($container, new BlackboardWidgetProvider());    
    } 
    
}

```
<?php

use CodeHqDk\MyDashboard\Widget\BlackboardWidget\BlackBoardWidgetType;
use CodeHqDk\MyDashboard\Widget\BlackboardWidget\Form\BlackBoardWidgetFormView;

/** @var BlackBoardWidgetFormView $view */


?>
<!DOCTYPE html>
<html lang="da">
<head>
    <?= $view->getHelper()->getSetupPageHead() ?>
</head>
<body>
<?= $view->getHelper()->getDesignHeader() ?>
<main class="container p-2">
    <div class="is-flex is-align-items-center my-3">
        <img class="image is-64x64 mr-2" src="<?= $view->getHelper()->getWidgetTypeIconUrl(new BlackBoardWidgetType()) ?>" alt="">
        <h4 class="title is-4">Indstilling af tavle-widget</h4>
    </div>
    <form action="<?= $view->getHelper()->getWidgetFormPostUrl() ?>" method="post">
        <?= $view->getHelper()->insertCommonHiddenFormElements() ?>
        <?= $view->getHelper()->insertPredefinedSettingsDropdown(); ?>
        <div class="field">
            <label class="label" for="message">Besked</label>
            <div class="control">
                <textarea class="textarea" id="message" name="message" rows="6" placeholder="Skriv din besked her..."><?= htmlspecialchars($view->getBlackBoardSettings()?->getMessage() ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></textarea>
            </div>
        </div>
        <?= $view->getHelper()->insertCommonSettingsFormElements() ?>
        <button class="button is-primary is-fullwidth mt-2" type="submit" name="save_widget_settings">Gem widget indstillinger</button>
    </form>
</main>
</body>
</html>


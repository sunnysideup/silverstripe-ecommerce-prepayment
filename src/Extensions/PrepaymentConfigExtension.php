<?php

declare(strict_types=1);

namespace Sunnysideup\EcommercePrepayment\Extensions;

use SilverStripe\Core\Extension;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\HTMLEditor\HTMLEditorField;

class PrepaymentConfigExtension extends Extension
{
    private static $db = [
        'PrepaymentMessageWithProduct' => 'HTMLText',
    ];



    /**
     * Update Fields.
     */
    public function updateCMSFields(FieldList $fields)
    {
        $fields->addFieldsToTab(
            'Root.Pricing',
            [
                HTMLEditorField::create('PrepaymentMessageWithProduct', 'Generic Prepayment Message')
                    ->setDescription('This message will be shown on all products that have a prepayment percentage set and are not yet for sale proper.'),
            ]
        );
    }
}

<?php declare(strict_types=1);

namespace FabianD\KvkNumberField;

use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsFilter;
use Shopware\Core\Framework\Plugin;
use Shopware\Core\Framework\Plugin\Context\InstallContext;
use Shopware\Core\Framework\Plugin\Context\UninstallContext;
use Shopware\Core\System\CustomField\CustomFieldTypes;

class KvkNumberField extends Plugin
{
    public function install(InstallContext $installContext): void
    {
        $this->createCustomerCustomFields($installContext);
    }

    public function uninstall(UninstallContext $uninstallContext): void
    {
        parent::uninstall($uninstallContext);

        if ($uninstallContext->keepUserData()) {
            return;
        }

        $this->deleteCustomerCustomFields($uninstallContext);
    }

    private function createCustomerCustomFields(InstallContext $installContext): void
    {
        $customFieldSetRepository = $this->container->get('custom_field_set.repository');

        // Check if the set already exists
        $criteria = new Criteria();
        $criteria->addFilter(new EqualsFilter('name', 'kvk_number_field_data'));
        $result = $customFieldSetRepository->search($criteria, $installContext->getContext());

        if ($result->getTotal() > 0) {
            return;
        }

        $customFieldSetRepository->create([
            [
                'name' => 'kvk_number_field_data',
                'config' => [
                    'label' => [
                        'en-GB' => 'KVK Number Field',
                        'nl-NL' => 'KVK Nummer Veld',
                        'de-DE' => 'KVK-Nummernfeld',
                    ],
                ],
                'relations' => [
                    [
                        'entityName' => 'customer',
                    ],
                ],
                'customFields' => [
                    [
                        'name' => 'chamber_of_commerce_number',
                        'type' => CustomFieldTypes::TEXT,
                        'config' => [
                            'label' => [
                                'en-GB' => 'Chamber of Commerce ID (KvK)',
                                'nl-NL' => 'KvK Nummer',
                                'de-DE' => 'Handelsregisternummer',
                            ],
                            'customFieldPosition' => 1,
                        ],
                    ],
                ],
            ],
        ], $installContext->getContext());
    }

    private function deleteCustomerCustomFields(UninstallContext $uninstallContext): void
    {
        $customFieldSetRepository = $this->container->get('custom_field_set.repository');

        $criteria = new Criteria();
        $criteria->addFilter(new EqualsFilter('name', 'kvk_number_field_data'));

        $result = $customFieldSetRepository->searchIds($criteria, $uninstallContext->getContext());

        if ($result->getTotal() > 0) {
            $customFieldSetRepository->delete(
                array_map(static fn($id) => ['id' => $id], $result->getIds()),
                $uninstallContext->getContext()
            );
        }
    }
}

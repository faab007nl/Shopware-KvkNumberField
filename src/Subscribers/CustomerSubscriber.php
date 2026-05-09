<?php declare(strict_types=1);

namespace FabianD\KvkNumberField\Subscribers;

use Shopware\Core\Checkout\Customer\CustomerEvents;
use Shopware\Core\Framework\Event\DataMappingEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RequestStack;

class CustomerSubscriber implements EventSubscriberInterface
{

    public function __construct(
        private readonly RequestStack $requestStack
    ) {
        //
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CustomerEvents::MAPPING_REGISTER_CUSTOMER => 'onDataMappingEvent',
        ];
    }

    public function onDataMappingEvent(DataMappingEvent $event): void
    {
        $request = $this->requestStack->getCurrentRequest();

        if (!$request) {
            return;
        }

        $cocIds = $request->request->all('chamberOfEcommerceIds');
        $firstId = $cocIds[0] ?? null;

        if ($firstId) {
            $output = $event->getOutput();

            $customFields = $output['customFields'] ?? [];
            $customFields['chamber_of_commerce_number'] = $firstId;

            $output['customFields'] = $customFields;

            $event->setOutput($output);
        }
    }

}

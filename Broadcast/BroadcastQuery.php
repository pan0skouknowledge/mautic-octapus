<?php

namespace MauticPlugin\MauticOctapusBundle\Broadcast;

use Doctrine\ORM\EntityManager;
use MauticPlugin\MauticOctapusBundle\Entity\Sms;

class BroadcastQuery
{
    public function __construct(
        private EntityManager $entityManager
    ) {
    }

    /**
     * ?p?st??fe? pending epaf?? ??a broadcast
     *
     * @param Sms $sms
     *
     * @return array
     */
    public function getPendingContacts(Sms $sms): array
    {
        $qb = $this->entityManager->createQueryBuilder();
        $qb->select('l')
            ->from('MauticPlugin\MauticYobotoBundle\Entity\Lead', 'l')
            ->where('l.smsOptIn = 1'); // ???sa?µ?ste a?????a t? f??t??

        return $qb->getQuery()->getResult();
    }

    /**
     * ?p?st??fe? published broadcasts (? µ?a s???e???µ???)
     *
     * @param int|null $id
     * @return Sms[]
     */
    public function getPublishedBroadcasts(?int $id = null): array
    {
        $qb = $this->entityManager->createQueryBuilder();
        $qb->select('s')
            ->from(Sms::class, 's')
            ->where('s.published = 1');

        if ($id !== null) {
            $qb->andWhere('s.id = :id')->setParameter('id', $id);
        }

        return $qb->getQuery()->getResult();
    }
}

<?php

namespace MauticPlugin\MauticOctapusBundle\Entity;

use Mautic\CoreBundle\Entity\CommonRepository;

class OctapusStatRepository extends CommonRepository
{
    public function getTableAlias(): string { return 'st'; }

    public function getSentCount($smsIds = null, $listId = null)
    {
        $q = $this->_em->getConnection()->createQueryBuilder();
        $q->select('count(s.id) as sent_count')
          ->from('octapus_sms_stats', 's');

        if ($smsIds) {
            if (!is_array($smsIds)) { $smsIds = [(int) $smsIds]; }
            $q->where($q->expr()->in('s.sms_id', $smsIds));
        }

        if ($listId) { $q->andWhere('s.list_id = '.(int) $listId); }

        $q->andWhere('s.is_failed = :false')->setParameter('false', false, 'boolean');

        $results = $q->executeQuery()->fetchAllAssociative();
        return $results[0]['sent_count'] ?? 0;
    }
}

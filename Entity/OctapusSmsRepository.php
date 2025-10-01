<?php

namespace MauticPlugin\MauticOctapusBundle\Entity;

use Doctrine\ORM\Query;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Mautic\CoreBundle\Entity\CommonRepository;

class OctapusSmsRepository extends CommonRepository
{
    public function getEntities(array $args = [])
    {
        $q = $this->_em->createQueryBuilder()
            ->select($this->getTableAlias())
            ->from(OctapusSms::class, $this->getTableAlias(), $this->getTableAlias().'.id');

        $args['qb'] = $q;
        return parent::getEntities($args);
    }

    public function getTableAlias(): string { return 's'; }

    public function upCount($id, $type = 'sent', $increaseBy = 1): void
    {
        $q = $this->_em->getConnection()->createQueryBuilder();
        $q->update('octapus_sms_messages')
          ->set($type.'_count', $type.'_count + '.(int) $increaseBy)
          ->where('id = '.(int) $id)
          ->executeStatement();
    }
}

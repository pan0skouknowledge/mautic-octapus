<?php

namespace MauticPlugin\MauticOctapusBundle\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Mapping as ORM;
use Mautic\CoreBundle\Entity\FormEntity;
use Mautic\CoreBundle\Entity\UuidInterface;
use Mautic\CoreBundle\Entity\UuidTrait;
use Mautic\LeadBundle\Entity\LeadList;

class OctapusSms extends FormEntity implements UuidInterface
{
    use UuidTrait;

    private $id;
    private $name;
    private $description;
    private $language = 'en';
    private $message;
    private $publishUp;
    private $publishDown;
    private $sentCount = 0;
    private $category;
    private $lists;
    private $stats;
    private $smsType = 'template';
    private $pendingCount = 0;

    public function __construct()
    {
        $this->lists = new ArrayCollection();
        $this->stats = new ArrayCollection();
    }

    public function __clone()
    {
        $this->id = null;
        $this->stats = new ArrayCollection();
        $this->sentCount = 0;
        parent::__clone();
    }

    // Getters / Setters
    public function getId() { return $this->id; }
    public function getName() { return $this->name; }
    public function setName($name) { $this->name = $name; return $this; }
    public function getDescription() { return $this->description; }
    public function setDescription($desc) { $this->description = $desc; }
    public function getLanguage() { return $this->language; }
    public function setLanguage($lang) { $this->language = $lang; }
    public function getMessage() { return $this->message; }
    public function setMessage($msg) { $this->message = $msg; }
    public function getPublishUp() { return $this->publishUp; }
    public function setPublishUp($dt) { $this->publishUp = $dt; }
    public function getPublishDown() { return $this->publishDown; }
    public function setPublishDown($dt) { $this->publishDown = $dt; }
    public function getSentCount() { return $this->sentCount; }
    public function setSentCount($c) { $this->sentCount = $c; }
    public function getCategory() { return $this->category; }
    public function setCategory($c) { $this->category = $c; return $this; }
    public function getLists() { return $this->lists; }
    public function addList(LeadList $list) { $this->lists[] = $list; return $this; }
    public function removeList(LeadList $list) { $this->lists->removeElement($list); }
    public function getStats() { return $this->stats; }
    public function getSmsType() { return $this->smsType; }
    public function setSmsType($type) { $this->smsType = $type; }
    public function getPendingCount() { return $this->pendingCount; }
    public function setPendingCount($c) { $this->pendingCount = $c; return $this; }
}

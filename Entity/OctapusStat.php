<?php

namespace MauticPlugin\MauticOctapusBundle\Entity;

use Mautic\CoreBundle\Entity\IpAddress;
use Mautic\LeadBundle\Entity\Lead;
use Mautic\LeadBundle\Entity\LeadList;

class OctapusStat
{
    private $id;
    private $sms;
    private $lead;
    private $list;
    private $ipAddress;
    private $dateSent;
    private $trackingHash;
    private $source;
    private $sourceId;
    private $tokens = [];
    private $details = [];
    private $isFailed = false;

    // Getters / Setters
    public function getId() { return (int) $this->id; }
    public function getSms() { return $this->sms; }
    public function setSms(OctapusSms $sms) { $this->sms = $sms; return $this; }
    public function getLead() { return $this->lead; }
    public function setLead(Lead $lead) { $this->lead = $lead; return $this; }
    public function getList() { return $this->list; }
    public function setList(LeadList $list) { $this->list = $list; return $this; }
    public function getIpAddress() { return $this->ipAddress; }
    public function setIpAddress(IpAddress $ip) { $this->ipAddress = $ip; return $this; }
    public function getDateSent() { return $this->dateSent; }
    public function setDateSent($dt) { $this->dateSent = $dt; return $this; }
    public function getTrackingHash() { return $this->trackingHash; }
    public function setTrackingHash($hash) { $this->trackingHash = $hash; return $this; }
    public function getSource() { return $this->source; }
    public function setSource($src) { $this->source = $src; return $this; }
    public function getSourceId() { return $this->sourceId; }
    public function setSourceId($id) { $this->sourceId = $id; return $this; }
    public function getTokens() { return $this->tokens; }
    public function setTokens(array $tokens) { $this->tokens = $tokens; return $this; }
    public function getDetails() { return $this->details; }
    public function setDetails(array $details) { $this->details = $details; return $this; }
    public function addDetail($type, $detail) { $this->details[$type][] = $detail; return $this; }
    public function isFailed() { return $this->isFailed; }
    public function setIsFailed(bool $failed) { $this->isFailed = $failed; return $this; }
}

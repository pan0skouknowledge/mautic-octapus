<?php

namespace Mautic\MauticOctapusBundle\Callback;

use Doctrine\Common\Collections\ArrayCollection;
use Mautic\MauticOctapusBundle\Exception\NumberNotFoundException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

interface CallbackInterface
{
    /**
     * Returns a "transport" string to match the URL path /sms/{transport}/callback.
     */
    public function getTransportName(): string;

    /**
     * Return all contacts that match the identifiers the service provides (likely phone number).
     *
     * @throws NumberNotFoundException
     * @throws BadRequestHttpException
     * @throws NotFoundHttpException
     */
    public function getContacts(Request $request): ArrayCollection;

    /**
     * Extract the message in the reply from the request.
     *
     * @throws BadRequestHttpException
     * @throws NotFoundHttpException
     */
    public function getMessage(Request $request): string;
}

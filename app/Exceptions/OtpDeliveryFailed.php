<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * The verification code could not be put in the vendor's inbox: the mail
 * transport failed, or the configured mailer never delivers (log/array).
 * The exception message is the internal reason; vendors see USER_MESSAGE.
 */
class OtpDeliveryFailed extends RuntimeException
{
    public const USER_MESSAGE = "We couldn't send the verification email. Please try again in a few minutes, or contact the administrator if it keeps happening.";
}

<?php

namespace App\Exceptions;

use Exception;

/**
 * Class CouldNotGetVisitSummaryDataForPDF
 *
 * Error trying to get visit summary data for pdf
 * Should be thrown when it can't get the summary data for the pdf generation
 *
 * @package App\Exceptions
 */
class CouldNotGetVisitSummaryDataForPDF extends Exception {}

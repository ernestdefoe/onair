<?php

namespace ErnestDefoe\OnAir\Event;

use ErnestDefoe\OnAir\Model\Stream;

class StreamStarted
{
    public function __construct(public Stream $stream)
    {
    }
}

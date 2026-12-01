<?php

namespace ErnestDefoe\OnAir\Event;

use ErnestDefoe\OnAir\Model\Stream;

class StreamEnded
{
    public function __construct(public Stream $stream)
    {
    }
}

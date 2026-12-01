<?php

namespace ErnestDefoe\OnAir;

use ErnestDefoe\OnAir\Event\StreamEnded;
use ErnestDefoe\OnAir\Event\StreamStarted;
use ErnestDefoe\OnAir\Model\Stream;
use ErnestDefoe\OnAir\Provider\ProviderManager;
use ErnestDefoe\OnAir\Provider\TwitchProvider;
use ErnestDefoe\OnAir\Provider\YouTubeProvider;
use Flarum\Foundation\AbstractServiceProvider;
use Flarum\Locale\TranslatorInterface;
use Illuminate\Contracts\Container\Container;
use Illuminate\Contracts\Events\Dispatcher;

class OnAirServiceProvider extends AbstractServiceProvider
{
    public function register(): void
    {
        // The provider registry. Pro resolves this same singleton and ->add()s
        // its RTMP/HLS provider, so both editions share one resolution path.
        $this->container->singleton(ProviderManager::class, function (Container $container) {
            return new ProviderManager(
                [new YouTubeProvider(), new TwitchProvider()],
                $container->make(TranslatorInterface::class)
            );
        });

        // The namespace was Ernestdefoe\OnAir\ (lower-case d) until this release: an extension that still
        // resolves these by that spelling gets the same shared instance (container keys are case-sensitive).
        foreach ([ProviderManager::class] as $abstract) {
            $this->container->alias($abstract, 'Ernestdefoe'.substr($abstract, 11)); // standards-ok: compat spelling
        }
    }

    public function boot(Dispatcher $events): void
    {
        // Translate model lifecycle into domain events the realtime listener
        // (and Pro) can subscribe to. The dispatcher is injected rather than
        // reached for via the event() global helper.
        Stream::created(function (Stream $stream) use ($events) {
            // After commit: going live saves inside a transaction, and a queued
            // realtime push must be able to read the new row.
            if ($stream->isLive()) {
                $stream->getConnection()->afterCommit(fn () => $events->dispatch(new StreamStarted($stream)));
            }
        });

        Stream::updated(function (Stream $stream) use ($events) {
            if ($stream->wasChanged('status') && $stream->status !== Stream::STATUS_LIVE) {
                $events->dispatch(new StreamEnded($stream));
            }
        });

        // Ending a stream via the Delete endpoint hard-deletes the row, so the
        // updated() hook above won't see it — fire the offline event here too so
        // realtime/Pro listeners always learn a live stream went offline.
        Stream::deleted(function (Stream $stream) use ($events) {
            if ($stream->status === Stream::STATUS_LIVE) {
                $events->dispatch(new StreamEnded($stream));
            }
        });
    }
}

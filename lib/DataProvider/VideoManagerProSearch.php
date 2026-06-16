<?php

namespace MovingImage\DataProvider;

use MovingImage\Client\VMPro\Entity\VideosRequestParameters;
use MovingImage\Client\VMPro\Interfaces\ApiClientInterface;
use MovingImage\DataProvider\Interfaces\DataProviderInterface;
use MovingImage\DataProvider\Wrapper\Video;

/**
 * Class VideoManagerProSearch.
 *
 * @author Plotkin Konstantin <constantin.plotkin@movingimage.com>
 */
class VideoManagerProSearch implements DataProviderInterface
{
    public function __construct(
        private readonly ApiClientInterface $apiClient,
    ) {
    }

    protected function searchVideos(array $options): mixed
    {
        return $this->apiClient->searchVideos($options['vm_id'], $this->createVideosRequestParameters($options));
    }

    /**
     * {@inheritdoc}
     */
    public function getAll(array $options): array
    {
        return $this->searchVideos($options)->getVideos();
    }

    /**
     * {@inheritdoc}
     */
    public function getOne(array $options): ?Video
    {
        $options['limit'] = 1;

        $videos = $this->getAll($options);

        if (count($videos) === 0) {
            return null;
        }

        $video = current($videos);

        $embedCode = $this->apiClient->getEmbedCode($options['vm_id'], $video->getId(), $options['player_id']);

        return new Video($video, $embedCode);
    }

    public function getCount(array $options): int
    {
        return $this->searchVideos($options)->getTotalCount();
    }

    /**
     * Converts array into VideosRequestParameters.
     */
    private function createVideosRequestParameters(array $options): VideosRequestParameters
    {
        $parameters = new VideosRequestParameters();

        $queryMethods = [
            'limit' => 'setLimit',
            'order' => 'setOrder',
            'search_term' => 'setSearchTerm',
            'search_field' => 'setSearchInField',
            'channel_id' => 'setChannelId',
            'order_property' => 'setOrderProperty',
            'offset' => 'setOffset',
            'id' => 'setVideoId',
            'publication_state' => 'setPublicationState',
        ];

        foreach ($queryMethods as $key => $method) {
            if (isset($options[$key])) {
                $parameters->$method($options[$key]);
            }
        }

        return $parameters;
    }
}

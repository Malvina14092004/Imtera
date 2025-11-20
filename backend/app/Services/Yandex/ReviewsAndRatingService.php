<?php

declare(strict_types=1);

namespace App\Services\Yandex;

use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Symfony\Component\DomCrawler\Crawler;

class ReviewsAndRatingService
{
    /**
     * Валидация урла.
     *
     * @param string|null $url
     *
     * @return void
     *
     * @throws Exception
     */
    public function validateUrl(?string $url): void
    {
        if (empty($url)) {
            throw new Exception('Url должен быть заполнен.');
        }
    }

    /**
     * Получить рейтинг.
     *
     * @param string $url
     *
     * @return string|null
     *
     * @throws GuzzleException
     */
    public function getRatingByUrl(string $url): ?string
    {
        $crawler = $this->getCrawler($url);

        $ratingNode = $crawler->filter('.business-summary-rating-badge-view__rating');

        return $ratingNode->count() > 0 ? trim($ratingNode->text()) : null;
    }

    /**
     * Получение количества всех отзывов.
     *
     * @param string $url
     *
     * @return string|null
     *
     * @throws GuzzleException
     */
    public function getAllReviewsCountAsText(string $url): ?string
    {
        $url = $this->prepareReviewsUrl($url);
        $crawler = $this->getCrawler($url);

        $ratingCountObject = $crawler->filter('h2.card-section-header__title._wide');

        return $ratingCountObject->count() > 0 ? $ratingCount = $ratingCountObject->text() : null;
    }

    /**
     * Получение отзывов.
     *
     * @param string $url
     * @param int $reviewsCount Количество необходимых отзывов.
     *
     * @return array
     *
     * @throws GuzzleException
     */
    public function getReviewsByUrl(string $url, int $reviewsCount): array
    {
        $url = $this->prepareReviewsUrl($url);
        $crawler = $this->getCrawler($url);

        $reviews = [];
        $reviewsNodes = $crawler->filter('.business-reviews-card-view__review');
        foreach ($reviewsNodes as $index => $node) {
            if ($index >= $reviewsCount) {
                break;
            }

            $reviewCrawler = new Crawler($node);

            $authorNode = $reviewCrawler->filter('.business-review-view__author-name');
            $dateNode = $reviewCrawler->filter('.business-review-view__header');
            $textNode = $reviewCrawler->filter('.business-review-view__body');
            $starsNode = $reviewCrawler->filter('.business-review-view__rating .business-rating-badge-view__stars'
                . '._spacing_normal');

            $ratingText = null;
            if ($starsNode->count()) {
                $ratingText = $starsNode->attr('aria-label');
            }

            $reviews[] = [
                'author' => $authorNode->count() ? trim($authorNode->text()) : null,
                'date' => $dateNode->count() ? trim($dateNode->text()) : null,
                'rating' => $ratingText,
                'text' => $textNode->count() ? trim($textNode->text()) : null,
            ];
        }

        return $reviews;
    }

    /**
     * Подготовка урла для отзывов.
     *
     * @param string $url
     *
     * @return string
     */
    private function prepareReviewsUrl(string $url): string
    {
        $url = strtok($url, '?');
        $url = rtrim($url, '/');

        return $url . '/reviews/';
    }

    /**
     * Получение объекта Crawler по url.
     *
     * @param string $url
     *
     * @return Crawler
     *
     * @throws GuzzleException
     */
    private function getCrawler(string $url): Crawler
    {
        $client = new Client([
            'headers' => [
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36(, like Gecko) '
                    . 'Chrome/117.0.0.0 Safari/537.36 Edg/117.0.2045.31',
                'Accept' => 'text/html',
            ]
        ]);
        $response = $client->get($url);
        $html = $response->getBody()->getContents();

        return new Crawler($html);
    }
}

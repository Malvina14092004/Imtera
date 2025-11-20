<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\Yandex\ReviewsAndRatingService;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;
use Symfony\Component\HttpFoundation\Response;

class YandexController extends Controller
{
    /**
     * Получение отзывов и рейтинга по ссылке.
     *
     * @param Request $request
     *
     * @return JsonResponse
     * @throws GuzzleException|Exception
     */
    private function getReviewsAndRatingByUrl(Request $request): JsonResponse
    {
        {
            $url = $request->input('url');
            $reviewsAndRatingService = new ReviewsAndRatingService();

            try {
                $reviewsAndRatingService->validateUrl($url);
                $ratingData = $reviewsAndRatingService->getRatingByUrl($url);
                $ratingCount = $reviewsAndRatingService->getAllReviewsCountAsText($url);
                $reviews = $reviewsAndRatingService->getReviewsByUrl($url, 10);

                return response()->json([
                    'company_rating' => [
                        'rating' => $ratingData,
                        'rating_count' => $ratingCount,
                        'rating_sscount' => phpversion(),
                    ],
                    'reviews' => $reviews
                ]);
            } catch (Exception $e) {
                return response()->json([
                    'message' => $e->getMessage()
                ], Response::HTTP_INTERNAL_SERVER_ERROR);
            }
        }
    }
}

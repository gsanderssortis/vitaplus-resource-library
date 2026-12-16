<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * TEMPORARY admin-only preview of the search results without the
 * public website (WordPress) results. Live /search is unchanged.
 * Remove this controller, its view and its route after review.
 */
class SearchPreviewController extends SolariumController
{
    public function search(Request $request) {
        $resultset = (object)[
            'documents'=>$this->solarium->searchSolr($request),
            'education'=>$this->solarium->searchEducation($request)
        ];

        $param = (!is_null($request->query('q')))?$request->query('q'):'';
        $sort = (!is_null($request->query('sort')))?$request->query('sort'):'';
        $sortdir = (!is_null($request->query('dir')))?$request->query('dir'):'';

        return view('search.result_preview',['resultset'=>$resultset,'query'=>$param,'sort'=>$sort,'sortdir'=>$sortdir]);
    }
}

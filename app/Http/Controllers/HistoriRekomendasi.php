<?php

class HistoryController extends Controller
{
    public function index()
    {
        $histories = MonthlyRecommendation::orderBy('bulan','desc')->get();
        return view('histori.index', compact('histories'));
    }
}

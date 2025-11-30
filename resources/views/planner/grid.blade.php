<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Bird Atlas Planner Grid</title>
    <meta name="description" content="Interactive grid view of birding activities and expedition planning">

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    {{-- <script src="https://cdn.tailwindcss.com"></script> --}}
    @vite(['resources/css/app.css'])
    @vite(['resources/js/app.js'])
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Ensure dark mode is always enabled
            const html = document.documentElement;
            html.classList.add('dark');
        });
    </script>
    <style>
        body {
            background: linear-gradient(135deg, #0f172a, #1e293b, #334155);
            min-height: 100vh;
        }

        /* Sticky table header styles */
        .sticky-header {
            position: sticky;
            top: 0;
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(10px);
            z-index: 10;
        }

        /* Sticky subcell column */
        .sticky-subcell {
            position: sticky;
            left: 0;
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(10px);
            z-index: 5;
            min-width: 220px;
            border-right: 1px solid rgba(55, 65, 81, 0.3);
        }

        .sticky-subcell::after {
            content: '';
            position: absolute;
            top: 0;
            right: -1px;
            width: 1px;
            height: 100%;
            background: rgba(55, 65, 81, 0.3);
        }

        /* Scrollable table container */
        .table-container {
            max-height: 700px;
            overflow-x: auto;
            overflow-y: auto;
            border-radius: 1rem;
            border: 1px solid rgba(55, 65, 81, 0.3);
        }

        .table-container::-webkit-scrollbar {
            width: 12px;
            height: 12px;
        }

        .table-container::-webkit-scrollbar-track {
            background: rgba(55, 65, 81, 0.3);
            border-radius: 6px;
        }

        .table-container::-webkit-scrollbar-thumb {
            background: rgba(156, 163, 175, 0.6);
            border-radius: 6px;
        }

        .table-container::-webkit-scrollbar-thumb:hover {
            background: rgba(156, 163, 175, 0.8);
        }

        /* Ensure sticky elements work together */
        .grid-table {
            border-collapse: separate;
            border-spacing: 0;
        }
    </style>

    <div class="min-h-screen py-16 px-4">
        <div class="max-w-7xl mx-auto">
            <!-- Header with Home Navigation -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-4">
                    <a href="{{ route('home') }}"
                        class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg transition duration-300">
                        🏠 Home
                    </a>
                    <h1 class="text-4xl font-bold text-white">📊 Bird Atlas Planner Grid</h1>
                </div>
                <p class="text-gray-300 max-w-2xl mx-auto text-center">Detailed grid view of birding activities
                    organized by location and date</p>
            </div>

            <!-- Filters Section -->
            <div class="bg-gray-800/90 backdrop-blur-sm rounded-lg p-6 mb-8 border border-gray-700">
                <form method="get" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-8 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Cluster</label>
                            <select name="cluster"
                                class="w-full h-11 bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">All Clusters</option>
                                @foreach ($clusters as $c)
                                    <option value="{{ $c }}" @selected($filters['cluster'] == $c)>{{ $c }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Subcell</label>
                            <select name="subcell"
                                class="w-full h-11 bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">All Subcells</option>
                                @foreach ($allSubcells as $s)
                                    <option value="{{ $s->id }}" @selected($filters['subcell'] == $s->id)>
                                        {{ $s->display_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Lead</label>
                            <select name="lead"
                                class="w-full h-11 bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">All Leads</option>
                                @foreach ($leads as $l)
                                    <option value="{{ $l }}" @selected($filters['lead'] == $l)>{{ $l }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Status</label>
                            <select name="status"
                                class="w-full h-11 bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Any Status</option>
                                @foreach (['COMPLETED', 'MISSED', 'PENDING', 'REJECTED', 'FORWARDED'] as $st)
                                    <option value="{{ $st }}" @selected($filters['status'] == $st)>
                                        {{ $st }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Start Date</label>
                            <input type="date" name="start_date"
                                class="w-full h-11 bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                value="{{ $filters['start_date'] }}">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">End Date</label>
                            <input type="date" name="end_date"
                                class="w-full h-11 bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                value="{{ $filters['end_date'] }}">
                        </div>

                        <div class="flex items-end">
                            <button type="submit"
                                class="text-sm  w-full h-11 bg-blue-600 hover:bg-blue-700 text-white px-2 py-2 rounded-lg transition duration-300 font-medium flex items-center justify-center">
                                🔍 Apply Filters
                            </button>
                        </div>
                        <div class="flex items-end">
                            <a href="{{ route('planner.exportGrid', request()->all()) }}"
                                class="text-sm  w-full h-11 bg-green-600 hover:bg-green-700 text-white px-1 py-4 rounded-lg transition duration-300 font-medium flex items-center justify-center">
                                <span>📥</span>
                                Export to Excel
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Grid Table -->
            <div class="bg-gray-800/90 backdrop-blur-sm rounded-lg overflow-hidden border border-gray-700">
                <div class="table-container">
                    <table class="w-full grid-table">
                        <thead>
                            <tr class="sticky-header">
                                <th rowspan="2"
                                    class="text-left font-semibold text-gray-300 py-4 px-6 border-r border-gray-700 sticky-subcell">
                                    Subcell</th>
                                <th rowspan="2"
                                    class="text-center font-semibold text-gray-300 py-4 px-4 border-r border-gray-700">
                                    Completed</th>
                                <th rowspan="2"
                                    class="text-center font-semibold text-gray-300 py-4 px-4 border-r border-gray-700">
                                    Coming Up</th>
                                <th colspan="{{ count($dates) }}"
                                    class="text-center font-semibold text-gray-300 py-4 px-4">{{ count($dates) }} Days
                                </th>
                            </tr>
                            <tr class="sticky-header">
                                @foreach ($dates as $d)
                                    <th
                                        class="text-center font-semibold text-gray-300 py-2 px-2 text-xs whitespace-nowrap border-r border-gray-700 last:border-r-0">
                                        {{ \Carbon\Carbon::parse($d['date'])->format('d M') }}</th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($subcells as $subcell)
                                <tr class="border-b border-gray-700/50 hover:bg-gray-700/30 transition-colors">
                                    <td class="py-4 px-6 border-r border-gray-700 sticky-subcell">
                                        <div class="font-semibold text-white">
                                            {{ $subcell->display_name }}
                                            @if ($subcell->place)
                                                <a href="{{ $subcell->place }}" target="_blank"
                                                    class="underline hover:text-blue-400 transition-colors ml-2">
                                                    📍
                                                </a>
                                            @endif
                                        </div>
                                    </td>

                                    {{-- Completed --}}
                                    <td class="text-center py-4 px-4 border-r border-gray-700">
                                        @php
                                            $completed =
                                                (int) $subcell->startupcompleted +
                                                (int) $subcell
                                                    ->walks()
                                                    ->whereIn('status', ['COMPLETED', 'FORWARDED'])
                                                    ->count();
                                        @endphp
                                        @if ($completed > 0)
                                            <span class="text-green-400 font-semibold">{{ $completed }}</span>
                                        @else
                                            <span class="text-gray-500">-</span>
                                        @endif
                                    </td>

                                    {{-- Coming Up --}}
                                    <td class="text-center py-4 px-4 border-r border-gray-700">
                                        @php
                                            $comingUp = (int) $subcell
                                                ->walks()
                                                ->where('status', 'PENDING')
                                                ->whereBetween('slot', [
                                                    $filters['start_date'] . ' 00:00:00',
                                                    $filters['end_date'] . ' 23:59:59',
                                                ])
                                                ->count();
                                        @endphp
                                        @if ($comingUp > 0)
                                            <span class="text-blue-400 font-semibold">{{ $comingUp }}</span>
                                        @else
                                            <span class="text-gray-500">-</span>
                                        @endif
                                    </td>

                                    {{-- Dates columns --}}
                                    @foreach ($dates as $idx => $d)
                                        <td class="py-2 px-2 text-center border-r border-gray-700 last:border-r-0">
                                            @php
                                                $cellWalks = $groupedWalks[$subcell->id][$d['date']] ?? null;
                                            @endphp
                                            @if ($cellWalks && $cellWalks->count())
                                                <div class="space-y-1">
                                                    @foreach ($cellWalks as $w)
                                                        <div
                                                            class="text-xs text-white font-medium bg-gray-600/50 rounded px-2 py-1">
                                                            {{ $w->lead ?: '-' }}
                                                            @if ($w->lead && $w->grouplink)
                                                                <a href="{{ $w->grouplink }}" target="_blank"
                                                                    class="inline-block ml-1 hover:opacity-75 transition-opacity">
                                                                    <svg class="w-4 h-4" fill="currentColor"
                                                                        viewBox="0 0 24 24"
                                                                        xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.742.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488" />
                                                                    </svg>
                                                                </a>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="text-gray-500">-</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>

                        <tfoot class="bg-gray-900/50 border-t border-gray-700 sticky-header">
                            <tr>
                                <th
                                    class="text-left font-semibold text-gray-300 py-4 px-6 border-r border-gray-700 sticky-subcell">
                                    Totals</th>
                                <th
                                    class="text-center font-semibold text-green-400 py-4 px-4 border-r border-gray-700">
                                    @if ($totals['completed'] > 0)
                                        {{ $totals['completed'] }}
                                    @else
                                        -
                                    @endif
                                </th>
                                <th class="text-center font-semibold text-blue-400 py-4 px-4 border-r border-gray-700">
                                    @if ($totals['coming_up'] > 0)
                                        {{ $totals['coming_up'] }}
                                    @else
                                        -
                                    @endif
                                </th>
                                @foreach ($totals['by_date'] as $count)
                                    <th
                                        class="text-center font-semibold text-yellow-400 py-4 px-2 border-r border-gray-700 last:border-r-0">
                                        @if ($count > 0)
                                            {{ $count }}
                                        @else
                                            -
                                        @endif
                                    </th>
                                @endforeach
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

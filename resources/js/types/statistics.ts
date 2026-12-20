export type Ranking = {
    items: { key: string | null; label: string | null; value: number }[];
    rest: number;
};

export type SeriesPoint = { key: string; views: number; visitors: number };

export type StatisticsTotals = {
    views: number;
    visitors: number;
    registrations: number;
};

export type StatisticsReport = {
    totals: StatisticsTotals;
    previous: StatisticsTotals;
    online: number;
    series: SeriesPoint[];
    heatmap: number[][];
    pages: Ranking;
    entries: Ranking;
    sources: Ranking;
    countries: Ranking;
    languages: Ranking;
    devices: Ranking;
    browsers: Ranking;
    systems: Ranking;
};

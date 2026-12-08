import { mountChart, readConfig } from '../helpers';

const formatRupiah = (value) => `Rp ${Math.round(Number(value) || 0).toLocaleString('id-ID')}`;

export default (el) => {
    const { labels, income, expense } = readConfig(el);

    mountChart(el, (dark) => ({
        series: [
            { name: 'Pemasukan', data: income },
            { name: 'Pengeluaran', data: expense },
        ],
        colors: ['#465FFF', '#F04438'],
        chart: {
            fontFamily: 'Outfit, sans-serif',
            type: 'bar',
            height: 320,
            toolbar: { show: false },
        },
        plotOptions: {
            bar: {
                columnWidth: '58%',
                borderRadius: 4,
                borderRadiusApplication: 'end',
            },
        },
        dataLabels: { enabled: false },
        stroke: { show: false },
        legend: {
            show: true,
            position: 'top',
            horizontalAlign: 'right',
            fontFamily: 'Outfit, sans-serif',
            fontSize: '12px',
            labels: { colors: dark ? '#E5E7EB' : '#364153' },
            markers: { size: 5, shape: 'circle', offsetX: -2 },
            itemMargin: { horizontal: 10 },
        },
        xaxis: {
            categories: labels,
            axisBorder: { show: false },
            axisTicks: { show: false },
            labels: {
                style: {
                    colors: dark ? '#94A3B8' : '#364153',
                    fontFamily: 'Outfit, sans-serif',
                    fontSize: '12px',
                },
            },
        },
        yaxis: {
            labels: {
                formatter: (value) => formatRupiah(value),
                style: {
                    colors: dark ? '#94A3B8' : '#364153',
                    fontFamily: 'Outfit, sans-serif',
                    fontSize: '12px',
                },
            },
        },
        grid: {
            borderColor: dark ? '#1E2640' : '#F3F4F6',
            strokeDashArray: 0,
            padding: { left: 4, right: 4 },
            yaxis: { lines: { show: true } },
            xaxis: { lines: { show: false } },
        },
        fill: { type: 'solid', opacity: 1 },
        tooltip: {
            shared: true,
            intersect: false,
            y: { formatter: (value) => formatRupiah(value) },
        },
    }));
};

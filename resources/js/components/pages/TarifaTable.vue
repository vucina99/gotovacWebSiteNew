<script>
export default {
    name: "TarifaTable",
    props: ["t", "locale"],
    data() {
        return {
            header1: false,
            header2: false,
            header3: false,
            // Tariff No. 1, by prescribed penalty: [defence, injured party, appeal, initiating documents, other submissions]
            rows: [
                ['35.000,00', '20.000,00', '60.000,00', '30.000,00', '15.000,00'],
                ['42.500,00', '23.750,00', '75.000,00', '37.500,00', '18.750,00'],
                ['55.000,00', '30.000,00', '100.000,00', '50.000,00', '25.000,00'],
                ['80.000,00', '42.500,00', '150.000,00', '75.000,00', '37.500,00'],
                ['105.000,00', '55.000,00', '200.000,00', '100.000,00', '50.000,00'],
                ['130.000,00', '67.500,00', '250.000,00', '125.000,00', '62.500,00'],
            ],
        }
    },
    methods: {
        // amounts are written in Serbian notation (10.000,00); English swaps the separators (10,000.00)
        amount(value) {
            return this.locale === 'en' ? value.replace(/[.,]/g, c => (c === '.' ? ',' : '.')) : value;
        },
    },
}
</script>

<template>
    <div class="table-responsive">
        <table class="table table-bordered table-sm align-middle">
            <thead class="table-light">
            <tr>
                <th class="text-nowrap  bg-primary text-white p-2 align-middle ">{{ t.kazna }}</th>
                <th class="wrap  bg-primary text-white p-2 thminwidth align-middle">
                    {{ t.odbrana }} <span v-show="header1"> {{ t['odbrana vise'] }} <br>
                    {{ t['odbrana sat'] }} </span> <a href="javascript:void(0)" class="border-bottom" :title="t['procitaj ceo tekst']"
                                                                 @click="header1 = !header1">  <br> <span v-show="!header1"> {{ t['procitaj zaglavlje'] }} <i
                    class="bi bi-arrow-down"></i>  </span> <span v-show="header1"> {{ t['smanji zaglavlje'] }} <i
                    class="bi bi-arrow-up"></i>  </span> </a>
                </th>
                <th class="wrap  bg-primary text-white p-2 thminwidth align-middle">
                    <strong>{{ t.zastupanje }}</strong><br>
                    {{ t.sat }}
                </th>
                <th class="wrap  bg-primary text-white p-2 thminwidth align-middle">
                    <strong>{{ t.zalba }} <span v-show="header3"> {{ t['zalba vise'] }} </span> <a
                            href="javascript:void(0)" class="border-bottom" :title="t['procitaj ceo tekst']"
                            @click="header3 = !header3">  <br> <span v-show="!header3"> {{ t['procitaj zaglavlje'] }} <i
                            class="bi bi-arrow-down"></i>  </span> <span v-show="header3"> {{ t['smanji zaglavlje'] }} <i
                            class="bi bi-arrow-up"></i>  </span> </a> </strong>
                </th>
                <th class="wrap  bg-primary text-white p-2 thminwidth align-middle">
                    <strong>{{ t.inicijalni }}</strong>: {{ t['inicijalni kratko'] }} <span v-show="header2"> {{ t['inicijalni vise'] }} </span> <a href="javascript:void(0)" :title="t['procitaj ceo tekst']" class="border-bottom"
                                                                       @click="header2 = !header2"> <br> <span
                    v-show="!header2"> {{ t['procitaj zaglavlje'] }} <i
                    class="bi bi-arrow-down"></i>  </span> <span v-show="header2"> {{ t['smanji zaglavlje'] }} <i
                    class="bi bi-arrow-up"></i>  </span> </a>
                </th>
                <th class="text-nowrap  bg-primary text-white align-middle p-2">{{ t['ostali podnesci'] }}</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="(row, index) in rows" :key="index">
                <td class="p-2">{{ t.kazne[index] }}</td>
                <td class="p-2" v-for="(value, col) in row" :key="col">{{ amount(value) }}</td>
            </tr>
            </tbody>
        </table>
    </div>
</template>

<style scoped>

</style>

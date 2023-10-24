import Field from "@app/service/Bid/Field";
import AbstractFieldList from "@app/service/Bid/AbstractFieldList";

class BalanceList extends AbstractFieldList {

    fields = {
        balances: {
            code_1110: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1110",
                    "name": "code_1110",
                    "description": "Нематериальные активы",
                    "misc": {"subSection": "section_1"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1120: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1120",
                    "name": "code_1120",
                    "description": "Результаты исследований и разработок",
                    "misc": {"subSection": "section_1"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1130: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1130",
                    "name": "code_1130",
                    "description": "Нематериальные поисковые активы",
                    "misc": {"subSection": "section_1"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1140: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1140",
                    "name": "code_1140",
                    "description": "Материальные поисковые активы",
                    "misc": {"subSection": "section_1"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1150: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1150",
                    "name": "code_1150",
                    "description": "Основные средства",
                    "misc": {"subSection": "section_1"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1160: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1160",
                    "name": "code_1160",
                    "description": "Доходные вложения в материальные ценности",
                    "misc": {"subSection": "section_1"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1170: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1170",
                    "name": "code_1170",
                    "description": "Финансовые вложения",
                    "misc": {"subSection": "section_1"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1180: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1180",
                    "name": "code_1180",
                    "description": "Отложенные налоговые активы",
                    "misc": {"subSection": "section_1"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1190: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1190",
                    "name": "code_1190",
                    "description": "Прочие внеоборотные активы",
                    "misc": {"subSection": "section_1"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1100: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1100",
                    "name": "code_1100",
                    "description": "ИТОГО по разделу I",
                    "disabled": true,
                    "misc": {"subSection": "section_1"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1210: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1210",
                    "name": "code_1210",
                    "description": "Запасы",
                    "misc": {"subSection": "section_2"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1220: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1220",
                    "name": "code_1220",
                    "description": "Налог на добавленную стоимость по приобретённым ценностям",
                    "misc": {"subSection": "section_2"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1230: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1230",
                    "name": "code_1230",
                    "description": "Дебиторская задолженность",
                    "misc": {"subSection": "section_2"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1240: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1240",
                    "name": "code_1240",
                    "description": "Финансовые вложения (за исключением денежных эквивалентов)",
                    "misc": {"subSection": "section_2"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1250: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1250",
                    "name": "code_1250",
                    "description": "Денежные средства и денежные эквиваленты",
                    "misc": {"subSection": "section_2"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1260: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1260",
                    "name": "code_1260",
                    "description": "Прочие оборотные активы",
                    "misc": {"subSection": "section_2"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1200: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1200",
                    "name": "code_1200",
                    "description": "ИТОГО по разделу II",
                    "disabled": true,
                    "misc": {"subSection": "section_2"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1600: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1600",
                    "name": "code_1600",
                    "description": "БАЛАНС",
                    "disabled": true,
                    "misc": {"subSection": "section_2"},
                    "section": "balances",
                    "isInputNameById": false,
                    "rules": quarter => ({
                        "validAssetsAndObligations": {
                            "targetValue": `@bid.principal.balances.${quarter}.code_1700`,
                        },
                        "greaterThanZero": true,
                    }),
                    "defaultValue": 0,
                }
            ),
            code_1310: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1310",
                    "name": "code_1310",
                    "description": "Уставный капитал (складочный капитал, уставный фонд, вклады товарищей)",
                    "misc": {"subSection": "section_3"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1320: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1320",
                    "name": "code_1320",
                    "description": "Собственные акции, выкупленные у акционеров",
                    "misc": {"subSection": "section_3"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1340: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1340",
                    "name": "code_1340",
                    "description": "Переоценка внеоборотных активов",
                    "misc": {"subSection": "section_3"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1350: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1350",
                    "name": "code_1350",
                    "description": "Добавочный капитал (без переоценки)",
                    "misc": {"subSection": "section_3"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1360: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1360",
                    "name": "code_1360",
                    "description": "Резервный капитал",
                    "misc": {"subSection": "section_3"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1370: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1370",
                    "name": "code_1370",
                    "description": "Нераспределенная прибыль (непокрытый убыток)",
                    "misc": {"subSection": "section_3"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1300: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1300",
                    "name": "code_1300",
                    "description": "ИТОГО по разделу III",
                    "disabled": true,
                    "misc": {"subSection": "section_3"},
                    "section": "balances",
                    "isInputNameById": false,
                    "rules": {"is_not": 0},
                    "defaultValue": 0,
                }
            ),
            code_1410: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1410",
                    "name": "code_1410",
                    "description": "Заемные средства",
                    "misc": {"subSection": "section_4"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1420: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1420",
                    "name": "code_1420",
                    "description": "Отложенные налоговые обязательства",
                    "misc": {"subSection": "section_4"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1430: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1430",
                    "name": "code_1430",
                    "description": "Оценочные обязательства",
                    "misc": {"subSection": "section_4"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1450: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1450",
                    "name": "code_1450",
                    "description": "Прочие обязательства",
                    "misc": {"subSection": "section_4"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1400: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1400",
                    "name": "code_1400",
                    "description": "ИТОГО по разделу IV",
                    "disabled": true,
                    "misc": {"subSection": "section_4"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1510: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1510",
                    "name": "code_1510",
                    "description": "Заемные средства",
                    "misc": {"subSection": "section_5"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1520: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1520",
                    "name": "code_1520",
                    "description": "Кредиторская задолженность",
                    "misc": {"subSection": "section_5"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1530: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1530",
                    "name": "code_1530",
                    "description": "Доходы будущих периодов",
                    "misc": {"subSection": "section_5"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1540: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1540",
                    "name": "code_1540",
                    "description": "Оценочные обязательства",
                    "misc": {"subSection": "section_5"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1550: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1550",
                    "name": "code_1550",
                    "description": "Прочие обязательства",
                    "misc": {"subSection": "section_5"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1500: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1500",
                    "name": "code_1500",
                    "description": "ИТОГО по разделу V",
                    "disabled": true,
                    "misc": {"subSection": "section_5"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_1700: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_1700",
                    "name": "code_1700",
                    "description": "БАЛАНС",
                    "disabled": true,
                    "misc": {"subSection": "section_5"},
                    "section": "balances",
                    "isInputNameById": false,
                    "rules": quarter => ({
                        "validAssetsAndObligations": {
                            "targetValue": `@bid.principal.balances.${quarter}.code_1600`,
                        },
                        "greaterThanZero": true,
                    }),
                    "defaultValue": 0,
                }
            ),
            code_2110: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_2110",
                    "name": "code_2110",
                    "description": "Выручка",
                    "misc": {"subSection": "fin_results"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_2120: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_2120",
                    "name": "code_2120",
                    "description": "Себестоимость продаж",
                    "misc": {"subSection": "fin_results"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_2100: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_2100",
                    "name": "code_2100",
                    "description": "Валовая прибыль (убыток)",
                    "disabled": true,
                    "misc": {"subSection": "fin_results"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_2210: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_2210",
                    "name": "code_2210",
                    "description": "Коммерческие расходы",
                    "misc": {"subSection": "fin_results"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_2220: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_2220",
                    "name": "code_2220",
                    "description": "Управленческие расходы",
                    "misc": {"subSection": "fin_results"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_2200: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_2200",
                    "name": "code_2200",
                    "description": "Прибыль (убыток) от продаж",
                    "disabled": true,
                    "misc": {"subSection": "fin_results"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_2310: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_2310",
                    "name": "code_2310",
                    "description": "Доходы от участия в других организациях",
                    "misc": {"subSection": "fin_results"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_2320: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_2320",
                    "name": "code_2320",
                    "description": "Проценты к получению",
                    "misc": {"subSection": "fin_results"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_2330: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_2330",
                    "name": "code_2330",
                    "description": "Проценты к уплате",
                    "misc": {"subSection": "fin_results"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_2340: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_2340",
                    "name": "code_2340",
                    "description": "Прочие доходы",
                    "misc": {"subSection": "fin_results"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_2350: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_2350",
                    "name": "code_2350",
                    "description": "Прочие расходы",
                    "misc": {"subSection": "fin_results"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_2300: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_2300",
                    "name": "code_2300",
                    "description": "Прибыль (убыток) до налогообложения",
                    "disabled": true,
                    "misc": {"subSection": "fin_results"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_2410: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_2410",
                    "name": "code_2410",
                    "description": "Налог на прибыль",
                    "misc": {"subSection": "fin_results"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_2411: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_2411",
                    "name": "code_2411",
                    "description": "Текущий налог на прибыль",
                    "misc": {"subSection": "fin_results"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_2412: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_2412",
                    "name": "code_2412",
                    "description": "Отложенный налог на прибыль",
                    "misc": {"subSection": "fin_results"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_2430: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_2430",
                    "name": "code_2430",
                    "description": "Изменение отложенных налоговых обязательств",
                    "misc": {"subSection": "fin_results"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_2450: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_2450",
                    "name": "code_2450",
                    "description": "Изменение отложенных налоговых активов",
                    "misc": {"subSection": "fin_results"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_2460: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_2460",
                    "name": "code_2460",
                    "description": "Прочее",
                    "misc": {"subSection": "fin_results"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
            code_2400: new Field(
                {
                    "component": "Specific/YoBalanceInput",
                    "model": "bid.principal.balances.*.code_2400",
                    "name": "code_2400",
                    "description": "Чистая прибыль (убыток)",
                    "disabled": true,
                    "misc": {"subSection": "fin_results"},
                    "section": "balances",
                    "isInputNameById": false,
                }
            ),
        }
    }

}

export default BalanceList;

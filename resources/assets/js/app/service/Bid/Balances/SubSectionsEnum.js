import AbstractEnum from "@/js/api/Enums/AbstractEnum";

class SubSectionsEnum extends AbstractEnum {
  static SECTION_1 = new SubSectionsEnum('section_1', 'РАЗДЕЛ I. ВНЕОБОРОТНЫЕ АКТИВЫ');
  static SECTION_2 = new SubSectionsEnum('section_2', 'РАЗДЕЛ II. ОБОРОТНЫЕ АКТИВЫ');
  static SECTION_3 = new SubSectionsEnum('section_3', 'РАЗДЕЛ III. КАПИТАЛ И РЕЗЕРВЫ');
  static SECTION_4 = new SubSectionsEnum('section_4', 'РАЗДЕЛ IV. ДОЛГОСРОЧНЫЕ ОБЯЗАТЕЛЬСТВА');
  static SECTION_5 = new SubSectionsEnum('section_5', 'РАЗДЕЛ V. КРАТКОСРОЧНЫЕ ОБЯЗАТЕЛЬСТВА');
  static FIN_RESULTS = new SubSectionsEnum('fin_results', 'ОТЧЕТ О ФИНАНСОВЫХ РЕЗУЛЬТАТАХ');
}

export default SubSectionsEnum;

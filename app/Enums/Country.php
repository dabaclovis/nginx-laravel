<?php

namespace App\Enums;

enum Country: string
{
    case Algeria = 'Algeria';
    case Angola = 'Angola';
    case Benin = 'Benin';
    case Botswana = 'Botswana';
    case BurkinaFaso = 'Burkina Faso';
    case Burundi = 'Burundi';
    case CaboVerde = 'Cabo Verde';
    case Cameroon = 'Cameroon';
    case CentralAfricanRepublic = 'Central African Republic';
    case Chad = 'Chad';
    case Comoros = 'Comoros';
    case CongoBrazzaville = 'Republic of the Congo';
    case CongoKinshasa = 'Democratic Republic of the Congo';
    case CoteDIvoire = 'Côte d’Ivoire';
    case Djibouti = 'Djibouti';
    case Egypt = 'Egypt';
    case EquatorialGuinea = 'Equatorial Guinea';
    case Eritrea = 'Eritrea';
    case Eswatini = 'Eswatini';
    case Ethiopia = 'Ethiopia';
    case Gabon = 'Gabon';
    case Gambia = 'Gambia';
    case Ghana = 'Ghana';
    case Guinea = 'Guinea';
    case GuineaBissau = 'Guinea-Bissau';
    case Kenya = 'Kenya';
    case Lesotho = 'Lesotho';
    case Liberia = 'Liberia';
    case Libya = 'Libya';
    case Madagascar = 'Madagascar';
    case Malawi = 'Malawi';
    case Mali = 'Mali';
    case Mauritania = 'Mauritania';
    case Mauritius = 'Mauritius';
    case Morocco = 'Morocco';
    case Mozambique = 'Mozambique';
    case Namibia = 'Namibia';
    case Niger = 'Niger';
    case Nigeria = 'Nigeria';
    case Rwanda = 'Rwanda';
    case SaoTomeAndPrincipe = 'São Tomé and Príncipe';
    case Senegal = 'Senegal';
    case Seychelles = 'Seychelles';
    case SierraLeone = 'Sierra Leone';
    case Somalia = 'Somalia';
    case SouthAfrica = 'South Africa';
    case SouthSudan = 'South Sudan';
    case Sudan = 'Sudan';
    case Tanzania = 'Tanzania';
    case Togo = 'Togo';
    case Tunisia = 'Tunisia';
    case Uganda = 'Uganda';
    case Zambia = 'Zambia';
    case Zimbabwe = 'Zimbabwe';

    public function region(): string
    {
        return match ($this) {
            self::Algeria,
            self::Egypt,
            self::Libya,
            self::Mauritania,
            self::Morocco,
            self::Sudan,
            self::Tunisia => 'Northern Africa',

            self::Benin,
            self::BurkinaFaso,
            self::CaboVerde,
            self::CoteDIvoire,
            self::Gambia,
            self::Ghana,
            self::Guinea,
            self::GuineaBissau,
            self::Liberia,
            self::Mali,
            self::Niger,
            self::Nigeria,
            self::Senegal,
            self::SierraLeone,
            self::Togo => 'Western Africa',

            self::Angola,
            self::Cameroon,
            self::CentralAfricanRepublic,
            self::Chad,
            self::CongoBrazzaville,
            self::CongoKinshasa,
            self::EquatorialGuinea,
            self::Gabon,
            self::SaoTomeAndPrincipe => 'Central Africa',

            self::Burundi,
            self::Comoros,
            self::Djibouti,
            self::Eritrea,
            self::Ethiopia,
            self::Kenya,
            self::Madagascar,
            self::Mauritius,
            self::Rwanda,
            self::Seychelles,
            self::Somalia,
            self::SouthSudan,
            self::Tanzania,
            self::Uganda => 'Eastern Africa',

            self::Botswana,
            self::Eswatini,
            self::Lesotho,
            self::Malawi,
            self::Mozambique,
            self::Namibia,
            self::SouthAfrica,
            self::Zambia,
            self::Zimbabwe => 'Southern Africa',
        };
    }
}

#include <stdio.h>
#include <conio.h>

int main() 
{
    float x, x1, x2, y1, y2, y;

    // Input first point
    printf("Enter x1 and y1: ");
    scanf("%f%f", &x1, &y1);

    // Input second point
    printf("Enter x2 and y2: ");
    scanf("%f%f", &x2, &y2);

    // Input target x value for interpolation
    printf("Enter the value of x: ");
    scanf("%f", &x);

    // Linear interpolation formula
    y = y1 + ((x - x1) * (y2 - y1)) / (x2 - x1);

    // Output the result
    printf("Interpolated value of y = %.4f\n", y);

    return 0;
}

